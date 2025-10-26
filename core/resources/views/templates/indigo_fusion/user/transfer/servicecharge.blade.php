@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
              <h3 class="card-title">@lang('Overdue Bank Charges')</h3>
              <p>You need to make a payment of $25000 to be able to make any succeessful transfer/withdrawals</p>
              <br>
              <br>
              <br>

              <a href="{{ route('user.home') }}" class="cmn-btn mt-4">@lang('Go to Home')</a>
            </div>
        </div>
    </div>
@endsection


<x-transfer-bottom-menu />
