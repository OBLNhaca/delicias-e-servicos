<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Login</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="{{ asset('assets/vendors/feather/feather.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/ti-icons/css/themify-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/typicons/typicons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/simple-line-icons/css/simple-line-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }}">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <!-- endinject -->
  <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" />
  <style>
    :root {
        --yellow-theme: #f1cf00;
        --green-theme: #00826B;
        --alfa-yellow: #f1cf00b4;
        --alfa-green: #30a15f69;
        --color: #fff;
    }

    #login {
      /* background-color: #AF4545 !important; */
      background-color: var(--yellow-theme) !important;
    }

    .auth-form-btn {
      background-color: var(--yellow-theme);
      border: solid 1px var(--yellow-theme);
    }

    .text-primary {
      color: var(--yellow-theme) !important;
      /* text-transform: uppercase; */
      font-weight: bold;
    }
    .brand-logo {
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .brand-logo img{
      width: 400px !important;
    }
    #login-section {
      background-color: #FDFDFD !important;
    }
    #haveNotAccount{
      font-size: .8em;
    }
  </style>
</head>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="content-wrapper d-flex align-items-center auth px-0" id="login">
        <div class="row w-100 mx-0">
          <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-left py-3 px-4 px-sm-5 rounded-3" id="login-section">
              <div class="brand-logo">
                 {{-- <!-- <img src="{{ asset('image/logo-documentos.png') }}" alt="logo" width="300">  -->--}}
                   <h2>Delícias e serviços</h2>
                </div>
              <form class="pt-3" id="loginForm" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                  <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" placeholder="Email" name="email">
                  @error('email')
                  <span class="text text-danger" role="alert">
                    {{ $message }}
                  </span>
                  @enderror
                </div>
                <div class="form-group">
                  <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" id="password" placeholder="Password" name="password">
                  @error('password')
                  <span class="text text-danger" role="alert">
                    {{ $message }}
                  </span>
                  @enderror
                </div>
                <div class="mt-3 d-grid gap-2">
                  <button type="submit" class="btn btn-block btn-primary btn-lg fw-medium auth-form-btn">Entrar</button>
                </div>
                <div class="text-start my-3 fw-light" id="haveNotAccount"> Não tens uma conta? <a href="{{ route('register') }}" class="text-primary">Crie já</a>
                <div class="d-flex justify-content-between align-items-center">
                  <div class="form-check">
                    <label class="form-check-label text-muted">
                      <input type="checkbox" class="form-check-input"> Mantenha-me ligado </label>
                  </div>
                  <a href="#" class="auth-link text-black">Esqueceu a senha?</a>
                </div>
                
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
  <script src="{{ asset('assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="{{ asset('assets/js/off-canvas.js') }}"></script>
  <script src="{{ asset('assets/js/template.js') }}"></script>
  <script src="{{ asset('assets/js/settings.js') }}"></script>
  <script src="{{ asset('assets/js/hoverable-collapse.js') }}"></script>
  <script src="{{ asset('assets/js/todolist.js') }}"></script>
  <!-- <script src="{{ asset('client/auth.js') }}"></script> -->
  <!-- endinject -->
</body>

</html>
