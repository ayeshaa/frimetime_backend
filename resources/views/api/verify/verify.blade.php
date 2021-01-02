@extends('layouts.layout')

@section('css')
  <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/animate-button/css/normalize.css')}}" />
  <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/animate-button/css/demo.css')}}" />
  <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/animate-button/css/component.css')}}" />
  <style>
    .progress-button{
      background: linear-gradient(#333, #444, #333);
      padding: 0 25px;
      line-height: 3.0;
      cursor: pointer;
    }
    .progress-button:hover{
      background: linear-gradient(#555, #666, #555);
      text-decoration: none;
    }
    .progress-button:focus{
      outline: none;
    }
    .progress-button .content::before, .progress-button .content::after {
      position: absolute;
      right: 20px;
      color: #a3cab4;
      font-family: "icomoon";
      opacity: 0;
      -webkit-transition: opacity 0.3s 0.3s;
      transition: opacity 0.3s 0.3s;
    }
    .progress-button .progress-inner{
      background: linear-gradient(#0e7138, #00b934, #0e7138);
    }

    .progress{
      height: 0;
    }
  </style>
  <script src="{{asset('assets/vendor/animate-button/js/modernizr.custom.js')}}"></script>

@endsection

@section('content')
  <div class="container-fluid">
    <div class="justify-content-center row" style="min-height: calc(100vh);align-items: center">
      <div style="width: 100%">
        <div class="text-center" style="width: 100%">
          <img src="{{asset('image/logo/logo.png')}}" style="width: 300px;">
        </div>
        <h4 id='text' class="text-center" style="width: 100%; font-family: sans-serif;text-transform: uppercase;letter-spacing: 1px">{{@$data['title']}}
          <br>
          <span style="font-size: 16px; text-transform: none; font-weight: 500;" id="message">{{@$data['msg']}}</span>
          <br>
          <span style="color: red;font-size: 14px; text-transform: none; font-weight: 300;" id="error_text"></span>
        </h4>
        <div class="text-center" style="width: 100%">
          <input type="hidden" id="verify_token" value="{{@$data['verify_token']}}">
          <div class="mt-3">
            {!! NoCaptcha::renderJs() !!}
            {!! NoCaptcha::display() !!}
          </div>
          <a class="progress-button" data-style="fill" data-horizontal id="verify_button">{{@$data['button']}}</a>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('js')
  <script src="{{asset('assets/vendor/animate-button/js/classie.js')}}"></script>
  <script src="{{asset('assets/vendor/animate-button/js/progressButton.js')}}"></script>
  <script>
    function ajax_send() {
      var verify_token = document.getElementById('verify_token').value;
      var catpcha = document.getElementById('g-recaptcha-response').value;
      $.post({
        url   : "{{route('verify_check')}}",
        data  : {
          "_token": "{{ csrf_token() }}",
          "token" : verify_token,
          "g-recaptcha-response": catpcha,
        },
        success: function (data) {
          $('#error_text').text("");
          if(data.key === 'request'){
            $.toast({
              heading: data.type,
              text: data.msg['g-recaptcha-response'][0],
              showHideTransition: 'slide',
              icon: data.type
            });
            $('#error_text').text(data.msg['g-recaptcha-response'][0]);
          }else{
            $.toast({
              heading: data.type,
              text: data.msg,
              showHideTransition: 'slide',
              icon: data.type
            });
          }
          if(data.type === 'error' && data.key === 'token'){
            $('#message').text("Your url was expired. Please try again.").css('color','#b00');
            $('#verify_button').text("RESEND VERIFY EMAIL").attr('href','{{url('/verify_send')}}');
          }else if (data.type === 'success' && data.key === 'success') {
            $('#message').text("Successfully verified.").css('color','green');
            $('#verify_button').text("GO TO HOME").attr('href','{{url('/')}}');
          }
        }
      });
    }
    [].slice.call( document.querySelectorAll( 'a.progress-button' ) ).forEach( function( bttn ) {
      new ProgressButton( bttn, {
        callback : function( instance ) {
          var progress = 0,
            interval = setInterval( function() {
              progress = Math.min( progress + Math.random() * 0.1, 1 );
              instance._setProgress( progress );
              if( progress === 1 ) {
                instance._stop(1);
                clearInterval( interval );
                ajax_send();
              }
            }, 200 );

        }
      } );
    } );

  </script>
@endsection