<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sign In</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fbd3e9, #fce4ec);
        }
        .container {
            width: 440px;
            margin: 70px auto;
            background: #fff;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(233, 30, 99, 0.25);
        }
        h2 {
            text-align: center;
            color: #e91e63;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            color: #444;
        }
        input {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #f8bbd0;
            font-size: 14px;
            box-sizing: border-box;
        }
        input:focus {
            outline: none;
            border-color: #e91e63;
            box-shadow: 0 0 6px rgba(233, 30, 99, 0.35);
        }
        button {
            width: 100%;
            padding: 14px;
            background: #e91e63;
            border: none;
            color: white;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #d81b60;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Đăng ký tài khoản</h2>

    <form method="POST" action="/signin">
        @csrf

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <label>Nhập lại Password</label>
            <input type="password" name="repass" required>
        </div>

        <div class="form-group">
            <label>MSSV</label>
            <input type="text" name="mssv" required>
        </div>

        <div class="form-group">
            <label>Lớp môn học</label>
            <input type="text" name="lopmonhoc">
        </div>

        <div class="form-group">
            <label>Giới tính</label>
            <input type="text" name="gioitinh">
        </div>

        <button type="submit">Đăng ký</button>
    </form>
</div>

</body>
</html>
