<?php
require_once 'common/config.php';

// Get banners
$stmt = $pdo->query("SELECT * FROM banners ORDER BY id DESC");
$banners = $stmt->fetchAll();

// Get latest courses
$stmt = $pdo->query("SELECT * FROM courses ORDER BY created_at DESC LIMIT 10");
$latestCourses = $stmt->fetchAll();

// Get top courses (by purchases)
$stmt = $pdo->query("
    SELECT c.*, COUNT(o.id) as purchase_count 
    FROM courses c 
    LEFT JOIN orders o ON c.id = o.course_id AND o.status = 'completed'
    GROUP BY c.id 
    ORDER BY purchase_count DESC 
    LIMIT 10
");
$topCourses = $stmt->fetchAll();

$page_title = 'Home';
include 'common/header.php';
include 'common/sidebar.php';
?>

 Search Bar 
<div class="p-4">
    <div class="relative">
        <input type="text" placeholder="Search courses..." class="w-full p-3 pl-10 border border-gray-300 rounded-full focus:outline-none focus:border-sky-600">
        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
    </div>
</div>

 Banner Slider 
<?php if (!empty($banners)): ?>
<div class="relative mb-6">
    <div id="bannerSlider" class="overflow-hidden">
        <div id="bannerContainer" class="flex transition-transform duration-500">
            <?php foreach ($banners as $banner): ?>
                <div class="w-full flex-shrink-0">
                    <div class="mx-4">
                        <img src="uploads/banners/<?php echo htmlspecialchars($banner['image']); ?>" 
                             alt="Banner" 
                             class="w-full h-48 object-cover rounded-lg">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

 Latest Courses 
<div class="mb-6">
    <div class="flex items-center justify-between px-4 mb-4">
        <h2 class="text-lg font-bold text-gray-800">Latest Courses</h2>
        <a href="course.php" class="text-sky-600 text-sm">View All</a>
    </div>
    
    <div class="overflow-x-auto">
        <div class="flex space-x-4 px-4">
            <?php foreach ($latestCourses as $course): ?>
                <div class="flex-shrink-0 w-64">
                    <a href="course_detail.php?id=<?php echo $course['id']; ?>" class="block bg-white rounded-lg shadow-md overflow-hidden">
                        <img src="uploads/courses/<?php echo htmlspecialchars($course['image']); ?>" 
                             alt="<?php echo htmlspecialchars($course['title']); ?>" 
                             class="w-full h-36 object-cover">
                        <div class="p-3">
                            <h3 class="font-medium text-gray-800 mb-2 line-clamp-2"><?php echo htmlspecialchars($course['title']); ?></h3>
                            <div class="flex items-center justify-between">
                                <span class="text-lg font-bold text-sky-600"><?php echo formatPrice($course['price']); ?></span>
                                <?php if ($course['mrp'] > $course['price']): ?>
                                    <span class="text-sm text-gray-500 line-through"><?php echo formatPrice($course['mrp']); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

 Top Courses 
<div class="mb-6">
    <div class="px-4 mb-4">
        <h2 class="text-lg font-bold text-gray-800">Top Courses</h2>
    </div>
    
    <div class="grid grid-cols-2 gap-4 px-4">
        <?php foreach ($topCourses as $course): ?>
            <a href="course_detail.php?id=<?php echo $course['id']; ?>" class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="uploads/courses/<?php echo htmlspecialchars($course['image']); ?>" 
                     alt="<?php echo htmlspecialchars($course['title']); ?>" 
                     class="w-full h-24 object-cover">
                <div class="p-3">
                    <h3 class="font-medium text-gray-800 text-sm mb-2 line-clamp-2"><?php echo htmlspecialchars($course['title']); ?></h3>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-sky-600"><?php echo formatPrice($course['price']); ?></span>
                        <?php if ($course['mrp'] > $course['price']): ?>
                            <span class="text-xs text-gray-500 line-through"><?php echo formatPrice($course['mrp']); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<script>
// Banner slider functionality
let currentSlide = 0;
const bannerContainer = document.getElementById('bannerContainer');
const totalSlides = <?php echo count($banners); ?>;

function nextSlide() {
    if (totalSlides > 1) {
        currentSlide = (currentSlide + 1) % totalSlides;
        bannerContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
    }
}

// Auto slide every 3 seconds
if (totalSlides > 1) {
    setInterval(nextSlide, 3000);
}
</script>

<?php include 'common/bottom.php'; ?>
