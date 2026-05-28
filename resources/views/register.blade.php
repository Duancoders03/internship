<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">


    <link rel="icon" href="{{ asset('assets/img/logo.png') }}" sizes="64x64" type="image/png">


    <title>Đăng ký</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


    {{-- --  gg font  ------------ --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">


    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/login.css') }}">

</head>

<body>

    <div class="login-container">
        <h2>Đăng ký</h2>
        <form method="POST" action="{{ route('register.store') }}">
            @csrf




            <!-- name input -->
            <div class="mb-3">
                <label for="email" class="form-label">Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                    name="name" placeholder="Nhập tên" value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            <!-- Email input -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                    name="email" placeholder="Nhập email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password input -->
            <div class="mb-3">
                <label for="password" class="form-label">Mật khẩu</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                    name="password" placeholder="Nhập mật khẩu" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!--  Confirm  password input -->
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Xác nhận lại mật khẩu</label>
                <input type="password" class="form-control @error('confirm_password') is-invalid @enderror"
                    id="confirm_password" name="confirm_password" placeholder="Nhập lại mật khẩu" disabled required>
                @error('confirm_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>



            <!-- Submit button -->
            <button type="submit" class="btn btn-primary w-100">Đăng ký</button>
        </form>

        <hr>

        <a href="{{ route('login') }}" class="text-center" style="text-decoration: none">Đăng Nhập</a>
    </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let password = document.getElementById('password');
        let confirmPasswordField = document.getElementById('confirm_password');

        password.oninput = () => {
            // Nếu mật khẩu đã được nhập, bỏ thuộc tính disabled của trường xác nhận mật khẩu
            if (password.value.length > 0) {
                confirmPasswordField.removeAttribute('disabled');
            } else {
                // Nếu mật khẩu trống, thêm thuộc tính disabled vào trường xác nhận mật khẩu
                confirmPasswordField.setAttribute('disabled', 'true');
            }
        };
    </script>
</body>

</html>
