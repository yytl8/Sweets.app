<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>تأكيد الدفع</title>
</head>
<body>
    <h3>مرحباً {{ $order->user->name }}</h3>
    <p>تم تأكيد الدفع للطلب رقم <strong>#{{ $order->id }}</strong>.</p>
    <p>شكراً لاستخدامك منصتنا.</p>
</body>
</html>
