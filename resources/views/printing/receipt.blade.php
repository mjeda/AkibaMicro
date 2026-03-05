<link rel="stylesheet" href="{{asset('assets/css/receipt.css')}}">
<link rel="stylesheet" href="https://unpkg.com/purecss@2.0.3/build/pure-min.css"
      integrity="sha384-cg6SkqEOCV1NbJoCu11+bm0NvBRc8IYLRGXkmNrqUBfTjmMYwNKPWBTIKyw9mHNJ" crossorigin="anonymous">

<div id="invoice-POS">

    <center id="top">
        <div class="logo"></div>
        <div class="info">
            <h2 style="font-weight: bold">TAQWA MICROFINANCE</h2>
            <h6>Mlandege Zanzibar</h6>
        </div><!--End Info-->
    </center><!--End InvoiceTop-->

    <div id="mid">
        <div class="info">
            <h3 style="text-align: center; text-decoration: underline; font-weight: bold">REPAYMENT SLIP</h3>
            <h5>Reference No.: {{$entry->document_no}}</h5>
            <h5>Paid At.: {{$entry->value_date->format('F d, Y')}}</h5>

        </div>
    </div><!--End Invoice Mid-->

    <hr/>

    <table class="table-bordered" border="1" style="border: dotted 1px #a5a2a2; border-collapse: collapse">
        <tr>
            <td><strong>Description:</strong></td>
            <td>{{$entry->description}}</td>
        </tr>

        <tr>
            <td><strong>Amount:</strong></td>
            <td>{{number_format($entry->credit)}}({{$entry->credit}})</td>
        </tr>
    </table>

    <div id="bot">
        <div id="legalcopy">
            <p class="legal"><strong>SIGNATURE AND STAMP</strong> 
            </p>
        </div>
        <hr/>

        <div>
            <p id="time_printed"></p>
            <p>Served by : {{$entry->user->username}}</p>
            <p>Printed by : {{auth()->user()->username}}</p>
            <p align="center">--Proudly Zanzibar--</p>
        </div>

    </div><!--End InvoiceBot-->
</div><!--End Invoice-->

<script>
    document.addEventListener("DOMContentLoaded", function(event) {
        window.print()
    });
</script>




