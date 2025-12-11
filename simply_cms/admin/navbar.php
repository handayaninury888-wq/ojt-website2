<!-- admin/navbar.php -->
<header style="
    background: linear-gradient(90deg, #66ff99, #007bff);
    padding: 20px 30px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    flex-wrap: wrap;
    gap: 15px;
">
    <!-- Bagian Kiri: Logo + Judul + Beranda -->
    <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
        <img 
            src="../assets/images/logo.png" 
            alt="Logo BMWI" 
            style="height: 40px; border-radius: 5px;" 
            onerror="this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIj48cmVjdCB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgZmlsbD0iIzY2ZmY5OSIvPjx0ZXh0IHg9IjUwIiB5PSI1MCIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjE2IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSJ3aGl0ZSI+TG9nbyBCTVdJPC90ZXh0Pjwvc3ZnPg=='"
        >
        <div>
            
            <p style="margin: 0; font-size: 24px; opacity: 0.9;">Bhakti Mandiri Wisata Indonesia</p>
        </div>
        <a 
            href="dashboard.php" 
            style="
                color: white;
                text-decoration: none;
                font-size: 22px;
                margin-left: 10px;
                display: flex;
                align-items: center;
            " 
            title="Kembali ke Beranda"
        >
            Home
        </a>
    </div>

    <!-- Tombol Logout -->
    <a 
        href="logout.php" 
        style="
            background: #fff;
            color: #007bff;
            padding: 8px 16px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: background 0.3s ease;
        " 
        onmouseover="this.style.background='#f0f0f0'" 
        onmouseout="this.style.background='#fff'"
    >
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path d="M6 12.5a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-1zm0-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-8A.5.5 0 0 1 6 4.5v-1zm2 4.5a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-6a.5.5 0 0 1-.5-.5v-1z"/>
            <path d="M10 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 2a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 2a2 2 0 1 1 0-4 2 2 0 0 1 0 4z"/>
        </svg>
        Logout
    </a>
</header>