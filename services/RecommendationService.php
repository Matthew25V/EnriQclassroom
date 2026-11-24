<?php
/**
 * Personalized Learning Recommendation Service
 * Rule-based pedagogical recommendation engine based on assessment performance
 */

declare(strict_types=1);

namespace EnriKlassroom\Services;

use EnriKlassroom\Models\Quiz;
use EnriKlassroom\Models\LearningModule;
use EnriKlassroom\Models\LearningRecommendation;
use EnriKlassroom\Models\LearningCategory;

class RecommendationService
{
    /**
     * Evaluate a completed assessment attempt and issue recommendations if score is below threshold
     */
    public static function evaluateAttempt(int $attemptId, int $userId, int $quizId, float $percentage): void
    {
        $config = require dirname(__DIR__) . '/config/app.php';
        $threshold = (float)($config['recommendation_threshold'] ?? 70);

        // If score meets or exceeds threshold, no remedial recommendation needed
        if ($percentage >= $threshold) {
            return;
        }

        $quiz = Quiz::findById($quizId);
        if (!$quiz) {
            return;
        }

        $categoryId = (int)$quiz['category_id'];
        $moduleId = !empty($quiz['module_id']) ? (int)$quiz['module_id'] : null;

        // If module_id not linked directly on quiz, find the first published module for this category
        if (!$moduleId) {
            $catModules = LearningModule::filter($categoryId);
            if (!empty($catModules)) {
                $moduleId = (int)$catModules[0]['module_id'];
            }
        }

        $module = $moduleId ? LearningModule::findById($moduleId) : null;
        $category = LearningCategory::findById($categoryId);
        $categoryName = $category['category_name'] ?? 'ICT Topic';

        // Construct targeted educational recommendation
        $reason = sprintf(
            "Scored %.1f%% on the '%s' assessment in %s, which is below the %d%% proficiency benchmark.",
            $percentage,
            $quiz['title'],
            $categoryName,
            (int)$threshold
        );

        $guidanceParts = [];
        if ($module) {
            $guidanceParts[] = "Review the core concepts in the module: '{$module['title']}'. Focus specifically on the learning objectives and practical review sections.";
        } else {
            $guidanceParts[] = "Revisit foundational study materials and reference guides in the {$categoryName} category within the Learning Hub.";
        }

        // Add topic-specific active learning guidance
        switch ($categoryId) {
            case 2: // Hardware
                $guidanceParts[] = "Launch the interactive 3D Hardware Simulation Hub or explore the Component Anatomy workbench to visually inspect motherboard connectors and installation sequences.";
                break;
            case 7: // Troubleshooting
                $guidanceParts[] = "Practice with the interactive Troubleshooting Scenarios and review POST diagnostic procedures in the Knowledge Library.";
                break;
            case 5: // Productivity
                $guidanceParts[] = "Complete the Keyboard Shortcut Trainer and review absolute cell reference formulas in the Digital Learning Sheets.";
                break;
            case 8: // Programming
                $guidanceParts[] = "Trace through flowchart logic and conditional execution rules outlined in the study guide.";
                break;
            default:
                $guidanceParts[] = "Download the accompanying Digital Learning Sheet for this topic to test yourself with guided practice exercises.";
                break;
        }

        $recommendationText = implode(" ", $guidanceParts);

        // Upsert pending recommendation in database to prevent duplicate remediation clutter
        LearningRecommendation::upsertPending([
            'user_id'               => $userId,
            'category_id'           => $categoryId,
            'module_id'             => $moduleId,
            'recommendation_text'   => $recommendationText,
            'recommendation_reason' => $reason
        ]);
    }
}

