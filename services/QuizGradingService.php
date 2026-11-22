<?php
/**
 * Automated Assessment & Grading Service
 * Secure server-side grading engine with database transactions
 */

declare(strict_types=1);

namespace EnriKlassroom\Services;

use EnriKlassroom\Config\Database;
use EnriKlassroom\Models\Quiz;
use EnriKlassroom\Models\QuizQuestion;
use EnriKlassroom\Models\QuizAttempt;
use EnriKlassroom\Models\AssessmentResult;
use EnriKlassroom\Models\AuditLog;
use Exception;
use RuntimeException;

class QuizGradingService
{
    /**
     * Grade a submitted quiz attempt within an atomic transaction
     *
     * @param int $quizId
     * @param int $userId
     * @param array $submittedAnswers Map of [question_id => user_answer_string]
     * @return array Grading summary
     */
    public static function grade(int $quizId, int $userId, array $submittedAnswers): array
    {
        $quiz = Quiz::findById($quizId);
        if (!$quiz || $quiz['publication_status'] !== 'published') {
            throw new RuntimeException("Assessment is not currently available for submission.");
        }

        $questions = QuizQuestion::getByQuizId($quizId);
        if (empty($questions)) {
            throw new RuntimeException("This assessment currently contains no questions to evaluate.");
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            // 1. Create Attempt Record
            $attemptId = QuizAttempt::create($userId, $quizId);

            $awardedScore = 0;
            $totalPossiblePoints = 0;
            $gradedAnswers = [];

            // 2. Evaluate Each Question Strictly Server-Side
            foreach ($questions as $question) {
                $qId = (int)$question['question_id'];
                $points = (int)$question['points'];
                $totalPossiblePoints += $points;

                $rawAnswer = isset($submittedAnswers[$qId]) ? trim((string)$submittedAnswers[$qId]) : '';
                $correctAnswer = trim((string)$question['correct_answer']);
                $qType = $question['question_type'];

                $isCorrect = false;

                if ($rawAnswer !== '') {
                    if ($qType === 'multiple_choice') {
                        // Strict case-insensitive trim match
                        $isCorrect = (strcasecmp($rawAnswer, $correctAnswer) === 0);
                    } elseif ($qType === 'identification') {
                        // Normalize multiple whitespace to single space, case-insensitive comparison
                        $normSubmitted = preg_replace('/\s+/', ' ', mb_strtolower($rawAnswer));
                        $normCorrect = preg_replace('/\s+/', ' ', mb_strtolower($correctAnswer));
                        $isCorrect = ($normSubmitted === $normCorrect);
                    }
                }

                $pointsAwarded = $isCorrect ? $points : 0;
                $awardedScore += $pointsAwarded;

                // Record individual answer to DB
                QuizAttempt::saveAnswer($attemptId, $qId, $rawAnswer, $isCorrect, $pointsAwarded);

                $gradedAnswers[] = [
                    'question_id'      => $qId,
                    'question_text'    => $question['question_text'],
                    'question_type'    => $qType,
                    'submitted_answer' => $rawAnswer,
                    'correct_answer'   => $correctAnswer,
                    'explanation'      => $question['explanation'],
                    'is_correct'       => $isCorrect,
                    'points_awarded'   => $pointsAwarded,
                    'max_points'       => $points
                ];
            }

            // 3. Compute Percentage and Status
            $percentage = $totalPossiblePoints > 0 ? round(($awardedScore / $totalPossiblePoints) * 100, 2) : 0.00;
            $passingScore = (int)$quiz['passing_score'];
            $isPassed = ($percentage >= $passingScore);
            $status = $isPassed ? 'passed' : 'failed';

            // 4. Update Attempt Record
            QuizAttempt::complete($attemptId, $awardedScore, $totalPossiblePoints, $percentage);

            // 5. Record in Assessment Results Table
            AssessmentResult::record([
                'attempt_id'      => $attemptId,
                'user_id'         => $userId,
                'quiz_id'         => $quizId,
                'score'           => $awardedScore,
                'total_questions' => count($questions),
                'percentage'      => $percentage,
                'status'          => $status
            ]);

            // 6. Generate Automated Learning Recommendations if score is below threshold
            RecommendationService::evaluateAttempt($attemptId, $userId, $quizId, $percentage);

            // 7. Audit Log
            AuditLog::record(
                $userId,
                'ASSESSMENT_COMPLETED',
                'QUIZ_ATTEMPT',
                $attemptId,
                "Completed quiz '{$quiz['title']}' with score {$awardedScore}/{$totalPossiblePoints} ({$percentage}%) - Status: {$status}"
            );

            // Commit transaction
            $pdo->commit();

            return [
                'attempt_id'       => $attemptId,
                'quiz_id'          => $quizId,
                'quiz_title'       => $quiz['title'],
                'category_name'    => $quiz['category_name'],
                'score'            => $awardedScore,
                'total_points'     => $totalPossiblePoints,
                'percentage'       => $percentage,
                'passing_score'    => $passingScore,
                'status'           => $status,
                'is_passed'        => $isPassed,
                'answers'          => $gradedAnswers
            ];

        } catch (Exception $e) {
            $pdo->rollBack();
            error_log("[" . date('Y-m-d H:i:s') . "] Grading Service Error: " . $e->getMessage() . PHP_EOL, 3, dirname(__DIR__) . '/storage/logs/database.log');
            throw new RuntimeException("Assessment grading could not be completed: " . $e->getMessage(), (int)$e->getCode(), $e);
        }
    }
}

