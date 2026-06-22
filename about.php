<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Saya - Leonardo</title>
    
</head>
 <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body{
            background: linear-gradient(135deg,#0f172a,#1e293b,#334155);
            min-height:100vh;
            color:white;
        }

        nav{
            background:rgba(15,23,42,0.9);
            backdrop-filter:blur(10px);
            padding:15px 30px;
            display:flex;
            justify-content:center;
            gap:30px;
            box-shadow:0 4px 15px rgba(0,0,0,0.3);
        }

        nav a{
            color:white;
            text-decoration:none;
            font-weight:600;
            transition:0.3s;
        }

        nav a:hover{
            color:#38bdf8;
        }

        main{
            padding:50px 20px;
        }

        h1{
            text-align:center;
            margin-bottom:30px;
            font-size:40px;
            color:#38bdf8;
        }

        .card{
            max-width:800px;
            margin:auto;
            background:rgba(30,41,59,0.95);
            border-radius:20px;
            padding:40px;
            box-shadow:0 10px 30px rgba(0,0,0,0.4);
            display:flex;
            flex-direction:column;
            align-items:center;
            gap:30px;
        }

        .profile-img{
            width:220px;
            height:220px;
            border-radius:50%;
            object-fit:cover;
            border:6px solid #38bdf8;
            box-shadow:0 0 25px rgba(56,189,248,0.5);
            transition:0.4s;
        }

        .profile-img:hover{
            transform:scale(1.05);
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        td{
            padding:18px;
            border-bottom:1px solid #475569;
        }

        td:first-child{
            font-weight:bold;
            color:#38bdf8;
            width:30%;
        }

        tr:last-child td{
            border-bottom:none;
        }

        .back-btn{
            display:inline-block;
            margin-top:30px;
            padding:12px 25px;
            background:#38bdf8;
            color:#0f172a;
            text-decoration:none;
            border-radius:10px;
            font-weight:bold;
            transition:0.3s;
        }

        .back-btn:hover{
            background:#0ea5e9;
            transform:translateY(-3px);
        }

        footer{
            text-align:center;
            padding:25px;
            color:#cbd5e1;
            margin-top:40px;
        }

        @media(max-width:768px){
            .card{
                padding:25px;
            }

            .profile-img{
                width:170px;
                height:170px;
            }

            h1{
                font-size:30px;
            }

            td{
                display:block;
                width:100%;
            }

            td:first-child{
                padding-bottom:5px;
            }
        }
    </style>

<body>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        
    </nav>

    <main style="padding: 20px; color: white;">
        <h1>Tentang Saya</h1>
        
        <div style="background: #1e293b; padding: 25px; border-radius: 15px; margin-top: 30px; display: flex; flex-direction: column; align-items: center; gap: 30px; max-width: 700px; margin-left: auto; margin-right: auto;">
            
            <div style="flex-shrink: 0;">
                <img src="ando.png" alt="Foto Leonardo" style="width: 200px; height: 200px; border-radius: 50%; object-fit: cover; border: 5px solid #0f172a; box-shadow: 0 4px 6px rgba(0,0,0,0.3);">
            </div> <div style="width: 100%;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr style="border-bottom: 1px solid #334155;">
                        <td style="padding: 15px; font-weight: bold; width: 30%;">Nama</td>
                        <td style="padding: 15px;">Leonardo Stenly Badelwair</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #334155;">
                        <td style="padding: 15px; font-weight: bold;">NIM</td>
                        <td style="padding: 15px;">2511016</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #334155;">
                        <td style="padding: 15px; font-weight: bold;">TTL</td>
                        <td style="padding: 15px;">Timika, 1 Januari 2006</td>
                    </tr>
                    <tr>
                        <td style="padding: 15px; font-weight: bold;">Prodi</td>
                        <td style="padding: 15px;">D4 Teknologi Rekayasa Internet</td>
                    </tr> 
                </table>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" style="display:inline-block; color:#94a3b8; text-decoration:none; font-weight: bold;">
                ← Kembali ke Home
            </a>
        </div>
    </main>

    <footer style="margin-top: 50px; text-align: center; color: #64748b; padding: 20px;">
        <p>&copy; 2026 Leonardo</p>
    </footer>
</body>
</html>