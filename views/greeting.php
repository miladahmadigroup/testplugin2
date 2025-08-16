<?php
$name = $name ?? 'کاربر عزیز';
$color = $color ?? 'primary';
?>
<div class="card border-<?php echo $color; ?>">
    <div class="card-header bg-<?php echo $color; ?> text-white">
        <h5 class="mb-0">پیام خوش‌آمدگویی</h5>
    </div>
    <div class="card-body">
        <h4>سلام <?php echo htmlspecialchars($name); ?>!</h4>
        <p>به سیستم اپ مرکزی خوش آمدید.</p>
        <button class="btn btn-primary" onclick="getTime()">دریافت زمان</button>
        <div id="timeResult" class="mt-3"></div>
    </div>
</div>

<script>
function getTime() {
    callCentralAPI('hello-test', 'time', {})
        .then(response => {
            if (response.success) {
                document.getElementById('timeResult').innerHTML = 
                    `<div class="alert alert-success">
                        زمان: ${response.data.time}<br>
                        تاریخ: ${response.data.date}
                    </div>`;
            }
        });
}
</script>