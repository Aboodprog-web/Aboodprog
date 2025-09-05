
<header style="background: linear-gradient(90deg, #4f8cff 0%, #6ed0f6 100%); color: #fff; box-shadow: 0 2px 8px #0001; position:relative;">
    <div class="container" style="display:flex;align-items:center;justify-content:space-between;min-height:60px;">
        <div style="display:flex;align-items:center;gap:10px;">
            <a href="/" style="display:flex;align-items:center;text-decoration:none;">
                <img src="/logo.png" alt="AboodProg Logo" style="height:40px;width:auto;margin-left:10px;">
                <span style="font-weight:bold;font-size:1.5rem;letter-spacing:1px;color:#fff;">AboodProg</span>
            </a>
            <button id="nav-toggle" class="hamburger-btn" aria-label="القائمة">
                <span class="hamburger-bar"></span>
                <span class="hamburger-bar"></span>
                <span class="hamburger-bar"></span>
            </button>
        </div>
        <nav class="main-nav">
            <a href="/about">من أنا</a>
            <a href="/courses">الكورسات</a>
            <a href="/projects">المشاريع</a>
            <a href="/blog">المقالات</a>
            <a href="/services">الخدمات</a>
            <a href="/contact">تواصل</a>
        </nav>
    </div>
    <div id="sidebar-nav" style="display:none;position:fixed;top:0;right:0;width:70vw;max-width:320px;height:100vh;background:#fff;box-shadow:-2px 0 12px #0002;z-index:9999;padding:2rem 1.2rem 1rem 1.2rem;">
        <button onclick="document.getElementById('sidebar-nav').style.display='none'" style="background:none;border:none;font-size:2rem;color:#4f8cff;position:absolute;top:18px;left:18px;cursor:pointer;" aria-label="إغلاق"><i class="fa fa-times"></i></button>
        <nav style="display:flex;flex-direction:column;gap:1.2rem;margin-top:2.5rem;">
            <a href="/about" style="color:#4f8cff;font-weight:bold;font-size:1.15rem;">من أنا</a>
            <a href="/courses" style="color:#4f8cff;font-weight:bold;font-size:1.15rem;">الكورسات</a>
            <a href="/projects" style="color:#4f8cff;font-weight:bold;font-size:1.15rem;">المشاريع</a>
            <a href="/blog" style="color:#4f8cff;font-weight:bold;font-size:1.15rem;">المقالات</a>
            <a href="/services" style="color:#4f8cff;font-weight:bold;font-size:1.15rem;">الخدمات</a>
            <a href="/contact" style="color:#4f8cff;font-weight:bold;font-size:1.15rem;">تواصل</a>
        </nav>
    </div>
</header>
