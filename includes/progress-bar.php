<?php
/**
 * PROGRESS BAR COMPONENT
 * Usage: <?php $currentStep = 1; include 'includes/progress-bar.php'; ?>
 */

// Prevent direct access
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    header('HTTP/1.0 404 Not Found');
    exit;
}

// Set default step if not defined
$currentStep = $currentStep ?? 1;

// Steps configuration
$steps = [
    1 => ['label' => 'Data Pemain', 'icon' => 'fa-user'],
    2 => ['label' => 'Informasi Club', 'icon' => 'fa-futbol'],
    3 => ['label' => 'Persetujuan', 'icon' => 'fa-file-contract'],
    4 => ['label' => 'Data Orang Tua', 'icon' => 'fa-users'],
    5 => ['label' => 'Review', 'icon' => 'fa-clipboard-check']
];
?>

<style>
.progress-container {
    background: white;
    border-radius: 60px;
    padding: 20px 30px;
    margin-bottom: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.progress-steps {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
}

.step {
    text-align: center;
    flex: 1;
    position: relative;
}

.step-circle {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: #e5e7eb;
    color: #9ca3af;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.2rem;
    margin: 0 auto 8px;
    transition: all 0.3s ease;
}

.step.active .step-circle {
    background: linear-gradient(135deg, #1a2980, #0f1a4d);
    color: white;
    transform: scale(1.1);
    box-shadow: 0 10px 20px rgba(26, 41, 128, 0.3);
}

.step.completed .step-circle {
    background: #10b981;
    color: white;
}

.step-label {
    font-size: 0.85rem;
    font-weight: 600;
    color: #6b7280;
}

.step.active .step-label {
    color: #1a2980;
    font-weight: 700;
}

.step-connector {
    flex: 1;
    height: 3px;
    background: #e5e7eb;
    margin: 0 10px;
    position: relative;
    top: -22px;
}

.step-connector.completed {
    background: linear-gradient(90deg, #1a2980, #10b981);
}

@media (max-width: 768px) {
    .progress-container {
        padding: 10px 15px;
        border-radius: 20px;
        margin-bottom: 20px;
    }
    
    .step-circle {
        width: 35px;
        height: 35px;
        font-size: 0.9rem;
        margin-bottom: 4px;
    }
    
    .step-label {
        font-size: 0.6rem;
        display: none; /* Sembunyikan label di layar sangat kecil agar tidak overflow */
    }

    .step.active .step-label {
        display: block; /* Hanya tampilkan label yang sedang aktif */
        position: absolute;
        top: 40px;
        left: 50%;
        transform: translateX(-50%);
        white-space: nowrap;
        background: white;
        padding: 2px 8px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        z-index: 10;
    }
    
    .step-connector {
        margin: 0 2px;
        top: -18px;
    }
}

/* Penyesuaian khusus untuk layar sangat sempit (ponsel) */
@media (max-width: 480px) {
    .progress-container {
        padding: 8px 10px;
    }
    .step-circle {
        width: 30px;
        height: 30px;
    }
}
</style>

<div class="progress-container">
    <div class="progress-steps">
        <?php foreach ($steps as $num => $step): 
            $isCompleted = $num < $currentStep;
            $isActive = $num == $currentStep;
            $stepClass = $isActive ? 'active' : ($isCompleted ? 'completed' : '');
        ?>
            <div class="step <?php echo $stepClass; ?>">
                <div class="step-circle">
                    <?php if ($isCompleted): ?>
                        <i class="fas fa-check"></i>
                    <?php else: ?>
                        <?php echo $num; ?>
                    <?php endif; ?>
                </div>
                <div class="step-label">
                    <i class="fas <?php echo $step['icon']; ?> me-1"></i>
                    <?php echo $step['label']; ?>
                </div>
            </div>
            
            <?php if ($num < count($steps)): ?>
                <div class="step-connector <?php echo $num < $currentStep ? 'completed' : ''; ?>"></div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>