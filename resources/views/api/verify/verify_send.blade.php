@extends('layouts.layout')

@section('css')
<style>
  .progress-button{
    background: #333;
    padding: 12px 20px 12px 10px;
    font-size: 14px;
    border-radius: 0 0 0 0;
    border: none;
    color: white;
  }
  .input_email{
    background: #eef;
    padding: 12px 5px 12px 25px;
    border: none;
    font-size: 14px;
    border-radius: 0 0 0 0;
  }
  .progress-button:focus,
  .input_email:focus{
    outline: none;
  }
</style>
@endsection

@section('content')
  <div class="container-fluid">
    <div class="justify-content-center row" style="min-height: calc(100vh);align-items: center">
      <div style="width: 100%">
        <div class="text-center" style="width: 100%">
          <img src="{{asset('image/logo/logo.png')}}" style="width: 300px;">
        </div>
        <h4 class="text-center" style="width: 100%; font-family: sans-serif;text-transform: uppercase;letter-spacing: 1px">EMAIL VERIFICATION
          <br>
          <span style="font-size: 16px; text-transform: none; font-weight: 500;" id="message">Please verify your email via email.</span>
          @if($errors->any())
            @foreach($errors->all() as $error)
              <br><span class="text-center" style="color: red;font-size: 14px; text-transform: none; font-weight: 300;">{{@$error}}</span>
            @endforeach
          @endif
        </h4>
        <form action="{{route('web_verify')}}" method="post">
          @csrf
          <div class="text-center" style="width: 100%">
            <input type="text" id="user" name="user" placeholder="username or email" class="input_email">
            <button class="progress-button" type="submit" id="verify_button">Verify Send</button>
          </div>
          <div>
            {!! NoCaptcha::renderJs() !!}
            {!! NoCaptcha::display() !!}
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@section('js')

@endsection