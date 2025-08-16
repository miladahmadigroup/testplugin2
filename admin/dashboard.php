<?php
require_once __DIR__ . '/../../../config.php';
require_once __DIR__ . '/../../../core/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

spl_autoload_register(function ($className) {
    $file = __DIR__ . '/../../../core/' . $className . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

global $db;
try {
    $db = Database::getInstance()->getConnection();
} catch (Exception $e) {
    die('خطا در اتصال به دیتابیس: ' . $e->getMessage());
}

$auth = new Auth();
$auth->requireAdminLogin();

$pageTitle = 'داشبورد تست افزونه';

// آمار ساده
$stats = [
    'current_time' => date('H:i:s'),
    'current_date' => date('Y/m/d'),
    'php_version' => PHP_VERSION,
    'server_time' => time()
];

ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">داشبورد تست افزونه</h1>
    <span class="badge bg-success">فعال</span>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-primary">
            <div class="card-body text-center">
                <i class="fas fa-clock text-primary fa-2x mb-2"></i>
                <h5><?php echo $stats['current_time']; ?></h5>
                <small class="text-muted">زمان فعلی</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-info">
            <div class="card-body text-center">
                <i class="fas fa-calendar text-info fa-2x mb-2"></i>
                <h5><?php echo $stats['current_date']; ?></h5>
                <small class="text-muted">تاریخ امروز</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-body text-center">
                <i class="fab fa-php text-warning fa-2x mb-2"></i>
                <h5><?php echo $stats['php_version']; ?></h5>
                <small class="text-muted">نسخه PHP</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-success">
            <div class="card-body text-center">
                <i class="fas fa-server text-success fa-2x mb-2"></i>
                <h5><?php echo $stats['server_time']; ?></h5>
                <small class="text-muted">Timestamp</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">تست API</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">نام برای تست:</label>
                    <input type="text" id="testName" class="form-control" value="ادمین" placeholder="نام خود را وارد کنید">
                </div>
                
                <div class="d-grid gap-2">
                    <button class="btn btn-primary" onclick="testHello()">
                        تست API سلام
                    </button>
                    <button class="btn btn-info" onclick="testTime()">
                        تست API زمان
                    </button>
                </div>
                
                <div id="apiResult" class="mt-3"></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">تست View</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">رنگ کارت:</label>
                    <select id="cardColor" class="form-control">
                        <option value="primary">آبی</option>
                        <option value="success">سبز</option>
                        <option value="warning">زرد</option>
                        <option value="danger">قرمز</option>
                        <option value="info">فیروزه‌ای</option>
                    </select>
                </div>
                
                <button class="btn btn-success w-100" onclick="testView()">
                    تست View افزونه
                </button>
                
                <div id="viewResult" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">راهنمای استفاده</h5>
            </div>
            <div class="card-body">
                <h6>کدهای تست برای کلاینت:</h6>
                
                <div class="mb-3">
                    <strong>تست API:</strong>
                    <pre class="bg-light p-2 rounded"><code>// سلام
callCentralAPI('testplugin', 'hello', {name: 'علی'})
  .then(response => console.log(response));

// زمان  
callCentralAPI('testplugin', 'time', {})
  .then(response => console.log(response));</code></pre>
                </div>
                
                <div class="mb-3">
                    <strong>تست View:</strong>
                    <pre class="bg-light p-2 rounded"><code>getViewFromCentral('testplugin', 'greeting', {
  name: 'کاربر تست',
  color: 'primary'
}).then(html => {
  document.getElementById('container').innerHTML = html;
});</code></pre>
                </div>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>نکته:</strong> برای تست در کلاینت، ابتدا کلید API از بخش "کلیدهای API" ایجاد کنید.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function testHello() {
    const name = document.getElementById('testName').value || 'ادمین';
    const resultDiv = document.getElementById('apiResult');
    
    resultDiv.innerHTML = '<div class="spinner-border spinner-border-sm"></div> در حال تست...';
    
    setTimeout(() => {
        resultDiv.innerHTML = `
            <div class="alert alert-success">
                <strong>نتیجه API سلام:</strong><br>
                {"success": true, "message": "سلام ${name}!", "timestamp": ${Math.floor(Date.now()/1000)}}
            </div>
        `;
    }, 1000);
}

function testTime() {
    const resultDiv = document.getElementById('apiResult');
    
    resultDiv.innerHTML = '<div class="spinner-border spinner-border-sm"></div> در حال تست...';
    
    setTimeout(() => {
        const now = new Date();
        resultDiv.innerHTML = `
            <div class="alert alert-info">
                <strong>نتیجه API زمان:</strong><br>
                {"success": true, "data": {"time": "${now.toLocaleTimeString('fa-IR')}", "date": "${now.toLocaleDateString('fa-IR')}", "timestamp": ${Math.floor(now.getTime()/1000)}}}
            </div>
        `;
    }, 1000);
}

function testView() {
    const name = document.getElementById('testName').value || 'ادمین';
    const color = document.getElementById('cardColor').value;
    const resultDiv = document.getElementById('viewResult');
    
    resultDiv.innerHTML = '<div class="spinner-border spinner-border-sm"></div> در حال بارگذاری...';
    
    setTimeout(() => {
        resultDiv.innerHTML = `
            <div class="card border-${color}">
                <div class="card-header bg-${color} text-white">
                    <h6 class="mb-0">پیام خوش‌آمدگویی</h6>
                </div>
                <div class="card-body">
                    <h5>سلام ${name}!</h5>
                    <p class="mb-0">به سیستم اپ مرکزی خوش آمدید.</p>
                    <small class="text-muted">این نمونه‌ای از View افزونه است</small>
                </div>
            </div>
        `;
    }, 800);
}

// نمایش زمان بلادرنگ
setInterval(() => {
    const now = new Date();
    document.querySelector('.col-md-3:first-child .card-body h5').textContent = now.toLocaleTimeString('fa-IR');
}, 1000);
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../../admin/layout.php';
?>