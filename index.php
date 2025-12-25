<?php
include 'includes/config.php';
include 'includes/header.php';
?>

<div class="container mt-5">
    <div class="jumbotron">
        <h1>Welcome to Penerbit UTHM Bookstore</h1>
        <p class="lead">Your one-stop shop for university books and publications.</p>
        <p class="lead">Browse our collection of academic books, research publications, and more.</p>
        <a class="btn btn-primary btn-lg" href="catalog.php" role="button">Browse Books</a>
        <?php if(!isset($_SESSION['user_id'])): ?>
            <a class="btn btn-outline-primary btn-lg" href="login.php" role="button">Login</a>
        <?php endif; ?>
    </div>
</div>

<div class="container mt-5">
    <div class="card shadow-lg border-0 overflow-hidden">
        <!-- Header with gradient -->
        <div class="card-header text-white" style="background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);">
            <div class="d-flex align-items-center">
                <div class="bg-white rounded-circle p-3 me-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-landmark text-primary fa-2x"></i>
                </div>
                <div>
                    <h3 class="mb-0">History of Penerbit UTHM</h3>
                    <p class="mb-0 opacity-75">Established since 2002</p>
                </div>
            </div>
        </div>
        
        <!-- Body with subtle background -->
        <div class="card-body position-relative" style="background: linear-gradient(to right, #f8f9fa 0%, #ffffff 100%);">
            <!-- Decorative corner elements -->
            <div class="position-absolute top-0 end-0 mt-3 me-3">
                <i class="fas fa-book-open text-light fa-3x opacity-25"></i>
            </div>
            
            <div class="position-relative z-1">
                <!-- Main content with elegant border -->
                <div class="border-start border-primary border-4 ps-4 mb-4">
                    <p class="lead mb-0">Pejabat Penerbit UTHM was officially established on December 1, 2002. Among the tasks that have been entrusted to the Pejabat Penerbit UTHM is to publish scholarly books as well as scholarly materials related to publication. The establishment of the Pejabat Penerbit UTHM is in line with the university's direction, which is the sharing of knowledge between academics and the community.</p>
                </div>
                
                <!-- Director Section -->
                <div class="card bg-light border-0 mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-user-tie text-primary fa-2x me-3"></i>
                            <h5 class="mb-0">Producer Directors</h5>
                        </div>
                        <p class="mb-3">Starting from the opening of the Pejabat Penerbit UTHM, it has been led by authoritative figures with the best capacity to lead and organize the affairs and direction, thus leading to its development and importance as it is today.</p>
                        
                        <!-- Timeline for directors -->
                        <div class="timeline">
                            <?php 
                            $directors = [
                                ['Assoc. Prof. Dr. Ahmad Zaidi bin Hj. Johari', '2002 - 2004'],
                                ['Prof. Hj. Mohd Imran bin Hj. Ghazali', '2006 - 2008'],
                                ['Prof. Hj. Ahmad Shakri bin Mat Seman', '2008 - 2009'],
                                ['Prof. Dato\' Dr. Ahmad Mujahid bin Ahmad Zaidi', '2009 - 2010'],
                                ['Prof. Dr. Ismail bin Abdul Rahman', '2010 - 2011'],
                                ['Prof. Dr. Mustafa bin Mat Deris', '2011 - 2012'],
                                ['Assoc. Prof. Dr. Rozilah binti Kasim', '2013 - 2014'],
                                ['Assoc. Prof. Dr. Sapi\'ee bin Jamel', '2015 - 2017'],
                                ['Prof. Ts. Dr. Amir bin Khalid', '2017 - 2023'],
                                ['Assoc. Prof. Dr. Akmal Nizam bin Mohammed', '2023 - 2025'],
                                ['Prof. Ts. Dr. Norzila binti Othman', '2025 - kini']
                            ];
                            
                            foreach ($directors as $director): ?>
                            <div class="timeline-item mb-3">
                                <div class="d-flex">
                                    <div class="timeline-marker bg-primary rounded-circle" style="width: 12px; height: 12px; margin-top: 5px;"></div>
                                    <div class="ms-3">
                                        <strong class="d-block"><?php echo $director[0]; ?></strong>
                                        <span class="badge bg-primary bg-opacity-25 text-primary"><?php echo $director[1]; ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Vision & Mission Cards -->
                <h5 class="mb-4 d-flex align-items-center">
                    <i class="fas fa-bullseye text-primary me-2"></i> Vision & Mission
                </h5>
                
                <div class="row mb-5">
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm" style="border-top: 4px solid #0d6efd;">
                            <div class="card-body text-center">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex p-4 mb-3">
                                    <i class="fas fa-eye text-primary fa-2x"></i>
                                </div>
                                <h5 class="text-primary">Vision</h5>
                                <p class="mb-0">To be a leading scholarly publisher</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 border-0 shadow-sm" style="border-top: 4px solid #0dcaf0;">
                            <div class="card-body text-center">
                                <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex p-4 mb-3">
                                    <i class="fas fa-rocket text-info fa-2x"></i>
                                </div>
                                <h5 class="text-info">Mission</h5>
                                <p class="mb-0">To be a catalyst for a culture of publishing among scholars and the main channel to publish quality scholarly works</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quality Objectives -->
                <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <div class="card-body">
                        <h5 class="mb-4 d-flex align-items-center">
                            <i class="fas fa-chart-line text-success me-2"></i> Quality Objectives
                        </h5>
                        
                        <div class="row">
                            <?php 
                            $objectives = [
                                ['Implement publishing activities for scholarly books', '10+ titles annually', 'fas fa-book', 'success'],
                                ['Implement publishing activities for teaching materials', '10+ modules & textbooks', 'fas fa-graduation-cap', 'primary'],
                                ['Implement publishing activities for journals & proceedings', '1000+ articles annually', 'fas fa-newspaper', 'warning'],
                                ['Implement marketing activities for publications', '5+ marketing events annually', 'fas fa-bullhorn', 'info'],
                                ['Implement training programs for university staff', '2+ sessions annually', 'fas fa-users', 'danger']
                            ];
                            
                            foreach ($objectives as $obj): ?>
                            <div class="col-md-12 mb-3">
                                <div class="d-flex align-items-center p-3 bg-white rounded shadow-sm">
                                    <div class="bg-<?php echo $obj[3]; ?> bg-opacity-10 rounded-circle p-3 me-3">
                                        <i class="fas <?php echo $obj[2]; ?> text-<?php echo $obj[3]; ?> fa-lg"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1"><?php echo $obj[0]; ?></h6>
                                        <p class="mb-0 text-muted">
                                            <i class="fas fa-target me-1"></i> Target: <?php echo $obj[1]; ?>
                                        </p>
                                    </div>
                                    <div class="badge bg-<?php echo $obj[3]; ?> bg-opacity-25 text-<?php echo $obj[3]; ?>">
                                        Objective
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Organizational Chart -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body">
                <h5 class="mb-4 d-flex align-items-center">
                    <i class="fas fa-sitemap text-info me-2"></i> Organizational Chart
                </h5>
            <div class="text-center">
                    <img src="assets/images/gambar_team.jpg" alt="Penerbit UTHM Team" class="img-fluid rounded shadow-sm">
            </div>
            
                <div class="text-center">
                    <img src="assets/images/carta_organisasi.webp" alt="Organizational Chart" class="img-fluid rounded shadow-sm">
                </div>
            </div>
        </div>

        <!-- Footer with subtle design -->
        <div class="card-footer bg-light text-center py-3">
            <p class="mb-0 text-muted">
                <i class="fas fa-university me-1"></i> 
                Continuing the legacy of excellence in academic publishing
            </p>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 20px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 6px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: linear-gradient(to bottom, #0d6efd, #0dcaf0);
}

.timeline-item {
    position: relative;
}

.timeline-marker {
    position: relative;
    z-index: 2;
}

.card {
    transition: transform 0.3s ease;
}

</style>

<?php include 'includes/footer.php'; ?>