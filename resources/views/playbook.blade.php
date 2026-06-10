<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{config('app.name')}}</title>
    
    <link rel="shortcut icon" type="image/x-icon" href="/favicon.png">
    <link rel="stylesheet" href="{{mix('css/print.css')}}">

    <style>
      @page {
        background-image: url("{{ public_path('img/play-bg.jpg') }}");
      }
    </style>

  </head>
  <body>

    <div style="text-align: center; padding-top:250px; padding-bottom:55px;">
      <img src="{{ public_path('img/logo.svg') }}">
      <h1 style="padding-top: 25px; text-align:center; color: #f26522; ">Fail Fast or Succeed</h1>
      <h2 style="padding-top: 0px; text-align:center; font-weight: normal;">Startup Playbook</h2>
    </div>

    <div style="border: 2px solid #cccccc; border-radius: 20px; padding: 10px 30px;" >
      <p>
        <strong>Name of Startup: </strong>{{$application->startup_name}}
      </p>
      <p>
        <strong>Name of Founder: </strong>{{$application->name}}
      </p>
      <p>
        <strong>Email: </strong>{{$application->email}}
      </p>
      <p>
        <strong>Contact: </strong>{{$application->phone}}
      </p>

      <div style="text-align: justify;">
        <strong>Idea: </strong>
        <p>
          {{$application->problem_solved}}
        </p>
      </div>
      
    </div>

    <page_break></page_break>

    <div class="p-8" id="target">
      <div class="container mx-auto  shadow-md p-5 print-box">
        
        @foreach ($fields as $count => $field)
          <x-print.common :field="$field" :application="$application" last="{{ $count+1 == count($fields) }}" />
        @endforeach
        
      </div>
    </div>

    <page_break></page_break>

    <h2 style="text-align: center; color: #f26522;">Expert Comments</h2>

    <div class="container mx-auto  shadow-md p-5 print-box">
      @foreach ($application->comments as $comment)
        
          <table style="margin-bottom:10px; padding-bottom: 10px; border-bottom: 1px solid #D9D9D9;">
            <tr>
              <td style="border: none; padding-bottom: 10px;"> 
                <table >
                  <tr>
                    <td style="border: none; padding: 0;">
                      <div>
                        <strong>{{$comment->expert->name}}</strong>
                      </div>
                      <div>
                        {{$comment->expert->designation}}, {{$comment->expert->organisation}}
                      </div>
                    </td>
                    <td style="border: none; padding: 0; text-align: right;">
                      <div style="font-size: 12px;">
                        {{\Carbon\Carbon::parse($comment->updated_at)->toDayDateTimeString()}}
                      </div>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>
            <tr>
              <td style="border: none;"> 
                {{-- <div>
                  {{$comment->remarks}}
                </div> --}}

                @if($comment->status == "completed")
                  <table>
                    <tr>
                      <td style="border: 0;">
                        <strong>Remarks on Idea/Product details</strong>
                        <p>{{$comment->remarks['idea']}}</p>
                      </td> 
                    </tr>
                    <tr>
                      <td style="border: 0;">
                        <strong>Remarks on Idea/Product evaluation</strong>
                        <p>{{$comment->remarks['evaluation']}}</p>
                      </td>
                    </tr>
                    <tr>
                      <td style="border: 0;">
                        <strong>Remarks on Proposed Implementation Structure</strong>
                        <p>{{$comment->remarks['implementation']}}</p>
                      </td>
                    </tr>
                    <tr>
                      <td style="border: 0;">
                        <strong>Remarks on Proposed Financial plans</strong>
                        <p>{{$comment->remarks['financial']}}</p>
                      </td>
                    </tr>
                    <tr>
                      <td style="border: 0;">
                        <strong>Other Remarks</strong>
                        <p>{{$comment->remarks['general']}}</p>
                      </td>
                    </tr>
                  </table>
                @else
                  <div>Comment not entered</div>
                @endif

              </td>
            </tr>
          </table>
          <page_break></page_break>
      @endforeach
    </div>

    {{-- <htmlpageheader name="page-header">
      <div style="text-align: right;" class="hidden-{PAGENO}">Fail Fast or Succeed - Playbook</div>
    </htmlpageheader> --}}

    <htmlpagefooter name="page-footer">
      <table style="width: 100%;">
        <tr>
          <td style="color: white;">Fail Fast or Succeed</td>
          <td style="text-align: right; color:white; ">Page No. {PAGENO} of {nb}</td>
        </tr>
      </table>
    </htmlpagefooter>
  </body>

</html>
