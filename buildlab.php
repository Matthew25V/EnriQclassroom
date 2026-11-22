<?php
$pageTitle = 'Build Lab';
$activePage = 'lab';
require __DIR__ . '/partials/header.php';
?>

<section class="page-hero lab-hero">
  <p class="eyebrow"><span class="status-dot"></span> EXPLORE / BUILD LAB</p>
  <h1>Meet the parts. <span class="text-accent">Make them fit.</span></h1>
  <p>Explore a motherboard workbench and a tempered-glass case layout. Select a station and parts to see the visual states change.</p>
  <div class="page-meta"><span>CSS-POWERED SIMULATION</span><span>NO DOWNLOADS</span><span>EXPLORE FREELY</span></div>
  <div style="margin-top: 1.25rem;">
    <a class="button button-primary" href="simulation.php" style="display: inline-flex; align-items: center; gap: 8px; font-weight: 700;">
      <span>Experience Interactive 3D WebGL Simulation (BuildHub)</span>
      <span aria-hidden="true">&rarr;</span>
    </a>
  </div>
</section>

<section class="lab-layout section-block">
  <div class="workbench">
    <div class="station-switch">
      <input type="radio" name="station" id="station-board" checked>
      <label for="station-board"><span>STATION 01</span>Motherboard</label>
      <input type="radio" name="station" id="station-case">
      <label for="station-case"><span>STATION 02</span>Chassis integration</label>

      <div class="station-views">
        <section class="station-view board-view" aria-label="Motherboard workbench view">
          <div class="station-heading"><div><p class="eyebrow">Workbench / 01</p><h2>Motherboard surface</h2></div><span class="board-size">E-ATX / ATX</span></div>
          <div class="board-stage">
            <div class="motherboard">
              <div class="board-label board-brand">ENRI<span>BOARD</span><small>BUILD SERIES / X870</small></div>
              <div class="board-io">I/O PANEL</div>
              <div class="board-slot cpu-slot"><span>CPU SOCKET</span><b>AM5</b><small>PROCESSOR</small></div>
              <div class="ram-bank"><span>DDR5 MEMORY CHANNELS</span><i>DIMM A1</i><i>DIMM A2</i><i>DIMM B1</i><i>DIMM B2</i></div>
              <div class="board-slot m2-slot"><span>M.2 NVMe</span><b>2280</b><small>SSD SLOT</small></div>
              <div class="board-chipset">CHIPSET<br><b>X870</b></div>
              <div class="pcie-slot pcie-one"><span>PCIe x16 · GPU</span></div>
              <div class="pcie-slot pcie-two"><span>PCIe x4</span></div>
              <div class="pcie-slot pcie-three"><span>PCIe x1</span></div>
              <div class="board-circuit circuit-a"></div><div class="board-circuit circuit-b"></div>
              <span class="board-screw screw-a"></span><span class="board-screw screw-b"></span><span class="board-screw screw-c"></span><span class="board-screw screw-d"></span>
            </div>
          </div>
          <div class="station-legend"><span><i class="legend-teal"></i> Key component zone</span><span><i class="legend-line"></i> Expansion / connector</span><span>Illustrative layout · not to scale</span></div>
        </section>

        <section class="station-view case-view" aria-label="Chassis integration station">
          <div class="station-heading"><div><p class="eyebrow">Workbench / 02</p><h2>Chassis integration</h2></div><span class="board-size">MID-TOWER</span></div>
          <div class="case-stage">
            <div class="pc-case">
              <div class="case-topline"></div><div class="case-frame frame-left"></div><div class="case-frame frame-right"></div>
              <div class="case-fans"><i></i><i></i><i></i></div>
              <div class="case-mobo"></div>
              <div class="case-cpu"></div>
              <div class="case-ram"><i></i><i></i><i></i><i></i></div>
              <div class="case-gpu"><span>GPU CLEARANCE</span></div>
              <div class="gpu-guide"></div>
              <div class="case-psu"><span>PSU MOUNT</span></div>
              <div class="case-glass-label">TEMPERED GLASS / SIDE PANEL</div>
            </div>
          </div>
          <div class="station-legend"><span><i class="legend-teal"></i> RGB fan zones</span><span><i class="legend-line"></i> GPU clearance guide</span><span>Interior layout · illustrative</span></div>
        </section>
      </div>
    </div>
  </div>

  <aside class="inventory">
    <div class="inventory-heading"><div><p class="eyebrow">Parts tray</p><h2>Component inventory</h2></div><span class="tray-count">04</span></div>
    <p class="inventory-intro">Select a part to mark it for your build. Selections are visual only.</p>
    <div class="part-list">
      <input type="checkbox" id="part-cpu">
      <label class="part-card" for="part-cpu"><span class="part-symbol">◈</span><span class="part-copy"><small>PROCESSOR / AM5</small><strong>AMD Ryzen CPU</strong><em>Ryzen 7 · 8 cores</em></span><span class="part-check">+</span></label>
      <input type="checkbox" id="part-gpu">
      <label class="part-card" for="part-gpu"><span class="part-symbol">▰</span><span class="part-copy"><small>GRAPHICS / PCIe</small><strong>RTX 5090 GPU</strong><em>Discrete graphics</em></span><span class="part-check">+</span></label>
      <input type="checkbox" id="part-ram">
      <label class="part-card" for="part-ram"><span class="part-symbol">▥</span><span class="part-copy"><small>MEMORY / DDR5</small><strong>DDR5 RAM</strong><em>Dual-channel kit</em></span><span class="part-check">+</span></label>
      <input type="checkbox" id="part-psu">
      <label class="part-card" for="part-psu"><span class="part-symbol">⏚</span><span class="part-copy"><small>POWER / ATX</small><strong>Power supply</strong><em>Modular PSU</em></span><span class="part-check">+</span></label>
    </div>
    <div class="lab-tip"><span>TIP</span><p>Check your motherboard and case specifications to confirm component compatibility before building a real PC.</p></div>
  </aside>
</section>

<section class="callout">
  <div class="callout-mark">↗</div><div><p class="eyebrow">Take the next step</p><h2>Build your vocabulary, too.</h2><p>Review the hardware learning path and connect each part to its purpose.</p></div>
  <a class="button button-outline" href="learninghub.php">Explore hardware basics <span aria-hidden="true">→</span></a>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
