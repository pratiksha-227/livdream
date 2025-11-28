<x-guest-layout>

    <div class="login-container">
        <div class="d-flex flex-column login-box">
        <!-- Logo -->
    <div class="logo">
      <img src="{{ asset('img/WhatsApp Image 2025-02-21 at 12.10.11 1.png') }}" alt="logo">
      <span class="head">Lived Dream</span>
    </div>

      


        <p class="font-bold text-xl">Create your account</p>

        <!-- Registration Form -->
        <form method="POST" action="{{ route('register') }}" class="form-group">
            @csrf

            <!-- Default to customer registration for public form -->
            <input type="hidden" name="usertype" value="3" />

            <!-- Username -->
            <div class="mt-4">
    <x-input-label for="username" :value="__('Username')" />
    <x-text-input id="username" class="block mt-1 w-full" type="text" name="username" :value="old('username')" required autocomplete="username" />
    <x-input-error :messages="$errors->get('username')" class="mt-2" />
</div>
            <!-- Email -->
              <div class="mt-4">    
              <x-input-label for="email" :value="__('Email')" />
              <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="email" />
              <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>


            <!-- Phone Number -->
            <div class="mt-4">
              <x-input-label for="phone" :value="__('Phone Number')" />
              <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" required autocomplete="tel" />
              <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>


      <!-- Password -->
      <div class="mt-4">
      <x-input-label for="password" :value="__('Password')" />
      <div class="relative">
        <x-text-input id="password" class="block mt-1 w-full pr-10" type="password" name="password" required autocomplete="new-password" />
        <span class="eye-icon" onclick="togglePassword('password', this)"><i class="fa-regular fa-eye"></i></span>
      </div>
      <x-input-error :messages="$errors->get('password')" class="mt-2" />
      </div>

      <!-- Confirm Password -->
      <div class="mt-4">
      <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
      <div class="relative">
        <x-text-input id="password_confirmation" class="block mt-1 w-full pr-10" type="password" name="password_confirmation" required autocomplete="new-password" />
        <span class="eye-icon" onclick="togglePassword('password_confirmation', this)"><i class="fa-regular fa-eye"></i></span>
      </div>
      <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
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
    

            <div class="button-group mt-4">
            <a class="text-sm font-bold text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800 no-underline" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>
            </div>

            <x-primary-button class="login ms-3 w-full justify-center text-center">
            {{ __('Register') }}
            </x-primary-button>
        </form>
        </div>

        <!-- Image Section -->
            <div class="image-side">
  <img src="{{ asset('img/login image.png') }}" alt="Register Image">
        </div>
  </div>

  <style>
    .toggle-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
      max-width: 300px;
      margin: 10px auto;
      background-color: #ddd;
      border: 2px solid #ccc;
      border-radius: 6px;
      overflow: hidden;
      height: 45px;
    }

    .toggle-option {
      flex: 1;
      text-align: center;
      padding: 10px 0;
      border: none;
      background-color: transparent;
      font-weight: bold;
      color: #333;
      cursor: default;
      transition: background-color 0.3s ease;
    }

    .toggle-option.active {
      background-color: #fff;
      color: #000;
    }
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      font-weight: 100;
      font-style: normal;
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

    .button-group{
      width: 100%;
      max-width: 300px;
          margin: 10px auto;
      display: flex;
      justify-content: flex-end;
    }

    .login{
      width:100%;
      text-align:center;
    }
    .eye-icon {
     position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 18px;
    }


    /*Tablet View */
    @media (max-width: 768px) {
      .login-container {
        flex-direction: column;
        width: 500px;
        height: auto;
        box-shadow: none;
        padding: 10px;
        height:700px;
      }

      .login-box {        width: 100%;
        padding: 15px;
        height:100%;
      }

      .logo {
        justify-content: center;
        text-align: center;
        width: 36%;
      }

      .logo img {
        display: block;
        margin: 0 auto;
      }
      
      .head {
        font-size: medium;
        display: block;
        text-align: center;
      }

      .form-group {
        width: 100%;
        max-width: none;
      }

      .button-group {
        width: 100%;
        max-width: none;
        justify-content: flex-end;
      }

      .login {
        width: 100%;
      }

      .toggle-container {
        width: 100%;
        height: 35px;
      }

      .image-side {
        display: none;
      }
    }
  </style>
</x-guest-layout>
