
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>شريط تنقل متحرك</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }
    .navbar {
      position: fixed;
      top: 0;
      width: 100%;
      background-color: transparent;
      transition: background-color 0.3s;
      padding: 15px 20px;
      z-index: 1000;
    }
    .navbar.scrolled {
      background-color: #333;
    }
    .navbar a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      transition: color 0.3s;
    }
    .navbar a:hover {
      color: #ffcc00;
    }
    .content {
      padding: 100px 20px;
    }
  </style>
</head>


  <div class="navbar" id="navbar">
    <a href="#home">الرئيسية</a>
    <a href="#about">من نحن</a>
    <a href="#services">الخدمات</a>
    <a href="#contact">اتصل بنا</a>
  </div>

  <div class="content">
    <h1>مرحبًا بك في موقعنا</h1>
    <p>هذا مثال على شريط تنقل متحرك يتغير لونه عند التمرير.</p>
    <p>قم بالتمرير لأسفل لمشاهدة التأثير.</p>
    <div style="height: 2000px;"></div>
  </div>

  <script>
    window.addEventListener('scroll', function() {
      var navbar = document.getElementById('navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });
  </script>
