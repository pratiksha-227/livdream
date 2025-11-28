<x-guest-layout>

  <!-- Session Status -->
  <x-auth-session-status class="mb-4" :status="session('status')" />

  <div class="login-container">
    <div class="d-flex flex-column login-box">
      <!-- Logo -->
       <div class="logo">
  <img src="{{ asset('img/WhatsApp Image 2025-02-21 at 12.10.11 1.png') }}" alt="logo">
        <span class="head">Lived Dream</span>
      </div>


      <p class="font-bold text-xl">Customer Login</p>

      <!-- Login Form -->
  <form method="POST" action="{{ route('login') }}" class="form-group">
        @csrf

        <input type="hidden" id="usertype" name="usertype" value="3" />
        @if(request('redirect'))
            <input type="hidden" name="redirect" value="{{ request('redirect') }}">
        @endif

        <div>
          <x-input-label for="email" :value="('Email')" />
          <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" placeholder="Example@gmail.com" required autofocus autocomplete="username" />
          <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="from-group mt-4 password-container">
          <x-input-label for="password" :value="('Password')" />
          <div class="relative">
            <x-text-input id="password" class="block mt-1 w-full pr-10" type="password" name="password" required autocomplete="current-password" />
            <span class="eye-icon" onclick="togglePassword('password', this)"><i class="fa-regular fa-eye"></i> </span>
          </div>
          <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="button-group mt-4">
          @if (Route::has('password.request'))
            <a class="text-sm font-bold text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800 no-underline" href="{{ route('password.request') }}">
              {{ __('Forgot password?') }}
            </a>
          @endif
        </div>

        <x-primary-button class="login ms-3 w-full justify-center text-center">
            {{ __('Log in') }}
        </x-primary-button>
      </form>

      <p class="signup-text" style="text-align:center; margin-top: 15px;">
        Don't have a customer account? <a href="{{ route('register') }}">Sign up</a>
      </p>
    </div>

    <!-- Image Section -->
    <div class="image-side">
      <img src="{{ asset('img/login image.png') }}" alt="Login Image">
    </div>
  </div>

  <script>
    // Password show/hide toggle
    function togglePassword(fieldId, icon) {
      const input = document.getElementById(fieldId);
      if (input.type === "password") {
        input.type = "text";
        icon.innerHTML = '<i class="fa-regular fa-eye-slash"></i>';
      } else {
        input.type = "password";
        icon.innerHTML = '<i class="fa-regular fa-eye"></i>';
      }
    }
  </script>

  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background-color: #f4f4f4;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .login-container {
      background: #fff;
      padding: 15px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      display: flex;
      width: 90%;
      height: 80%;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      width: 60%;
      margin-bottom: 10px;
    }

    .logo img {
      height: 50px;
      width: 50px;
    }

    .login-box {
      width: 50%;
      padding: 5px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .image-side {
      width: 50%;
    }

    .image-side img {
      width: 100%;
      height: 100%;
    }

    .form-group {
      width: 75%;
      max-width: 300px;
    }

    .head {
      color: black;
      font-weight: bold;
      font-size: x-large;
    }

    .button-group {
      width: 100%;
      max-width: 300px;
      margin: 10px auto;
      display: flex;
      justify-content: flex-end;
    }

    .login {
      width: 100%;
      text-align: center;
    }

    /* Password eye icon */
    .relative {
      position: relative;
    }

    .eye-icon {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 18px;
    }

    /* Tablet View */
    @media (max-width: 768px) {
      .login-container {
        flex-direction: column;
        width: 500px;
        height: auto;
        box-shadow: none;
        padding: 10px;
        height: 700px;
      }

      .login-box {
        width: 100%;
        padding: 15px;
        height: 100%;
      }

      .logo {
        justify-content: center;
        text-align: center;
        width: 36%;
      }

      .head {
        font-size: medium;
        text-align: center;
      }

      .form-group {
        width: 100%;
      }

      .button-group {
        width: 100%;
        justify-content: flex-end;
      }

      .image-side {
        display: none;
      }
    }
  </style>
</x-guest-layout>


