<?php
/**
 * developers.php - Team/Developers page.
 * EDIT the $developers array below with your group's actual names and roles.
 * ITEL 203 - Smart Order Management System
 */

require_once '../classes/Auth.php';
$auth = new Auth();
$auth->requireLogin();

// ─── EDIT THIS ARRAY WITH YOUR GROUP'S ACTUAL INFO ───────────────
$developers = [
    [
        'name'    => 'Julian Carl B. Malolos',
        'role'    => 'Lead Developer / Backend',
        'tasks'   => ['Database design', 'Auth system', 'Order.php class', 'Reports page'],
        'github'  => 'https://github.com/',
        'initials'=> 'JM',
        'color'   => '#C4874A',
        'photo'   => '../assets/img/julian.jpg',
    ],
    [
        'name'    => 'Lebrone Angelo C. Aramil',
        'role'    => 'Frontend Developer / UI',
        'tasks'   => ['Bootstrap UI', 'Dashboard', 'Customer management', 'About page'],
        'github'  => 'https://github.com/',
        'initials'=> 'LA',
        'color'   => '#4361ee',
        'photo'   => '../assets/img/lebrone.jpg',
    ],
    [
        'name'    => 'David Jamil C. Esteban',
        'role'    => 'Full Stack / Deployment',
        'tasks'   => ['XAMPP setup', 'InfinityFree deployment', 'GitHub management', 'Canva presentation'],
        'github'  => 'https://github.com/',
        'initials'=> 'DE',
        'color'   => '#2ecc71',
        'photo'   => '../assets/img/david.jpg',
    ],
];
// ─────────────────────────────────────────────────────────────────

$pageTitle = 'Developers – Smart OMS';
include '_navbar.php';
?>

<div class="page-header text-center mb-5">
    <h1><i class="bi bi-code-slash me-2" style="color:#C4874A;"></i>Meet the Developers</h1>
    <p>ITEL 203 – Group Performance Task #2 &nbsp;|&nbsp; Section: _______ &nbsp;|&nbsp; <?= date('Y') ?></p>
</div>

<div class="row g-4 justify-content-center">
    <?php foreach ($developers as $dev): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 text-center">
            <div class="card-body p-4">
                <!-- Avatar -->
                <?php if (!empty($dev['photo'])): ?>
                    <img src="<?= htmlspecialchars($dev['photo']) ?>"
                         class="mx-auto mb-3 rounded-circle d-block"
                         style="width:80px;height:80px;object-fit:cover;border:3px solid <?= $dev['color'] ?>;">
                <?php else: ?>
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                         style="width:80px;height:80px;background:<?= $dev['color'] ?>;font-family:Syne,sans-serif;font-size:1.6rem;font-weight:800;color:#fff;">
                        <?= $dev['initials'] ?>
                    </div>
                <?php endif; ?>
                <h5 class="fw-bold mb-1" style="font-family:Syne,sans-serif;"><?= htmlspecialchars($dev['name']) ?></h5>
                <span class="badge mb-3" style="background:<?= $dev['color'] ?>;"><?= htmlspecialchars($dev['role']) ?></span>
                <hr>
                <div class="text-start">
                    <small class="text-muted fw-semibold d-block mb-2">CONTRIBUTIONS</small>
                    <?php foreach ($dev['tasks'] as $task): ?>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-check-circle-fill" style="color:<?= $dev['color'] ?>;"></i>
                        <span class="small"><?= htmlspecialchars($task) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="card-footer border-0 pb-3" style="background:transparent;">
                <a href="<?= htmlspecialchars($dev['github']) ?>" target="_blank" class="btn btn-sm btn-outline-dark">
                    <i class="bi bi-github me-1"></i>GitHub Profile
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="card mt-5">
    <div class="card-body text-center py-4">
        <h6 class="fw-bold mb-2" style="font-family:Syne,sans-serif;">Course Information</h6>
        <p class="text-muted mb-1">ITEL 203 – Web Systems and Technologies</p>
        <p class="text-muted mb-1">Group Performance Task #2: Secure OOP PHP Web Application with Relational Database</p>
        <p class="text-muted mb-0">Academic Year <?= date('Y') ?></p>
    </div>
</div>

<?php include '_footer.php'; ?>
