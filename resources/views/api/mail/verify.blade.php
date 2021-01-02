@component('mail::message')
  <div>
    <h1>Verify your email address</h1>
    <p>
      Thanks for signing up for FRIMETIME! We're excited to have you as an user.
      Click on button to verify your email adress.
    </p>
    <p>If you received this email by mistake, simply delete it.</p>
    <p style="text-align: center; margin-top: 30px">
      <a href="{{env('APP_URL')}}/verify/{{@$user->verify_token}}"
         style="padding: 10px 15px; color:white; background: blue;text-decoration: none; margin-left: auto; margin-right: auto">
        Verify Email
      </a>
    </p>
    <h5 style="margin-top: 30px">Thanks</h5>
    <p>The FRIMETIME Team</p>
    <hr>
    <p>If you’re having trouble clicking the button, copy and paste the URL below into your web browser.</p>
    <a>{{env('APP_URL')}}/verify/{{@$user->verify_token}}</a>
  </div>
@endcomponent