<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Staff Panel</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: url('https://akcdn.detik.net.id/community/media/visual/2022/11/19/kubah-hijau-gedung-dprmpr-senayan-jakarta_169.png?w=700&q=90') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            backdrop-filter: brightness(40%);
        }

        .container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            width: 330px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        h2 {
            margin-bottom: 20px;
            font-size: 20px;
            font-weight: bold;
        }

        .input-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            background: #fff;
            border-radius: 8px;
            border: 1px solid #c07837;
            padding: 8px;
        }

        .input-group img {
            width: 22px;
            margin-right: 8px;
            opacity: 0.7;
        }

        .input-group input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 14px;
        }

        button {
            width: 120px;
            padding: 10px;
            border: none;
            background: #a05a2c;
            color: #fff;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
            transition: 0.3s;
        }

        button:hover {
            background: #8a491f;
        }
    </style>
</head>

<body>
    <div class="container">
        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf

            <h2>Staff Panel</h2>


            <div class="input-group">
                <img src="https://cdn-icons-png.flaticon.com/512/891/891399.png" />
                <input type="email" name="email" placeholder="Enter your email" required>
                @error('email')
                    <div style="color:red;">{{ $message }}</div>
                @enderror
            </div>

            <div class="input-group">
                <img src="https://cdn-icons-png.flaticon.com/512/3064/3064197.png" />
                <input type="password" name="password" placeholder="Input passwords" />
            </div>


            <button type="submit" style="margin-top:15px;">
                Login
            </button>
        </form>

    </div>
</body>

</html>
