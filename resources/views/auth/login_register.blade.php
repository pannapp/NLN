<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login-Register</title>
    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('assets/login/css/style.css')}}">
</head>
<body>
    <div class="container" id="container">
        <div class="form-container register-container">
            <form action="{{ route('register.post') }}" method="POST" id="form_register">
                <h1>Đăng ký mua hàng</h1>
                @csrf
                <input type="text" name="username" placeholder="Tên tài khoản" required>
                <input type="text" name="name" placeholder="Họ và tên" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="phone" placeholder="Số điện thoại" required>
                <input type="password" name="password" placeholder="Mật khẩu" required>
                <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu" required>
                @if ($errors->any())
                    <script>
                        alert("{{ implode('\n', $errors->all()) }}");
                    </script>
                @endif
                <button type="submit">Đăng ký</button>
                <span>Quay lại trang chủ</span>
                <div class="social-container">
                    <a href="{{ route('customer.home') }}" class="social"><i class="lni lni-home"></i></a>
                </div>
            </form>

        </div>

        @if(session('success'))
            <script>
                alert("{{ session('success') }}");
            </script>
        @endif
        <div class="form-container login-container">
            <form action="{{ route('login.post') }}" method="POST" id="form_login">
                @csrf
                <h1>Đăng nhập</h1>
                <input type="text" name="username" placeholder="Tên tài khoản">
                <input type="password" name="password" placeholder="Mật khẩu">
                @if ($errors->has('username'))
        			<div style="color:red;font-size:14px;" >{{ $errors->first('username') }}</div>
    			@endif
                <button type="submit">Đăng nhập</button>
                <span>Quay lại trang chủ</span>
                <div class="social-container">
                    <a href="{{ route('customer.home') }}" class="social"><i class="lni lni-home"></i></a>
                </div>
            </form>
        </div>
    
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1 class="title">Chào mừng <br>thành viên mới</h1>
                    <p>Nếu bạn đã có tài khoản, hãy nhấn vào đăng nhập.</p>
                    <button class="ghost" id="login">Đăng nhập
                        <i class="lni lni-arrow-left login"></i>
                    </button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1 class="title">Chào mừng <br> bạn đã trở lại</h1>
                    <p>Nếu bạn chưa có tài khoản trước đây, hãy nhấn vào nút đăng ký.</p>
                    <button class="ghost" id="register">Đăng ký
                        <i class="lni lni-arrow-right register"></i>
                    </button>
                </div>

            </div>

        </div>

    </div>

    <script src="{{asset('assets/login/js/script.js')}}"></script>
    <script>
        document.querySelector("#form_login").addEventListener("submit", function(event) {
            const usernameInput = document.querySelector("input[name='username']");
            const passwordInput = document.querySelector("input[name='password']");

            // Đặt lại thông báo lỗi cũ
            usernameInput.setCustomValidity("");
            passwordInput.setCustomValidity("");

            let hasError = false;

            // Kiểm tra tên tài khoản
            if (!usernameInput.value) {
                usernameInput.setCustomValidity("Vui lòng nhập tên tài khoản!");
                usernameInput.reportValidity();
                hasError = true;
            }

            // Kiểm tra mật khẩu
            if (!passwordInput.value) {
                passwordInput.setCustomValidity("Vui lòng nhập mật khẩu!");
                if (!hasError) passwordInput.reportValidity();
                hasError = true;
            }

            // Nếu có lỗi thì chặn submit
            if (hasError) {
                event.preventDefault();
            }
        });

        // ✅ XÓA lỗi khi người dùng bắt đầu nhập lại
        document.querySelector("input[name='username']").addEventListener("input", function() {
            this.setCustomValidity("");
        });

        document.querySelector("input[name='password']").addEventListener("input", function() {
            this.setCustomValidity("");
        });
    </script>
</body>
</html>