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
        <h4 class="text-center" style="width: 100%; font-family: sans-serif;text-transform: uppercase;letter-spacing: 1px">Be the first to know
          <br>
          <span style="font-size: 16px; text-transform: none; font-weight: 500;" id="message">Sign up to get latest updates!</span>
          @if($errors->any())
            @foreach($errors->all() as $error)
              <br><span class="text-center" style="color: red;font-size: 14px; text-transform: none; font-weight: 300;">{{@$error}}</span>
            @endforeach
          @endif
          @if(session()->has('msg'))
            <br><span class="text-center" style="color: green;font-size: 14px; text-transform: none; font-weight: 300;">{!! session()->get('msg') !!}</span>
          @endif
        </h4>
        <form action="{{route('subscribe')}}" method="post">
          @csrf
          <div class="text-center" style="width: 100%">
            <input type="text" id="email" name="email" placeholder="email address" class="input_email">
            <button class="progress-button" type="submit" id="verify_button">Subscribe Now</button>
          </div>
        </form>
        <div class="text-center mt-3">
          <a href="https://frimetime.web.app" target="_blank" class="btn btn-dark btn-xl text-uppercase" style="background: #333">Get the app now!</a>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('js')
  @if(!empty($notification))
    <input type="hidden" id="noti_type" value="{{$notification['type']}}">
    <input type="hidden" id="noti_header" value="{{$notification['header']}}">
    <input type="hidden" id="noti_msg" value="{{$notification['msg']}}">
    <script>
      var code = $('#noti_type').val();
      var header = $('#noti_header').val();
      var msg = $('#noti_msg').val();
      $.toast({
        heading: header,
        text: msg,
        showHideTransition: 'slide',
        icon: code
      })
    </script>
  @endif
@endsection