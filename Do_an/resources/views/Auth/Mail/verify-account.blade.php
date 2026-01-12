<h3>Hello <strong>{{ $account->username }}</strong> !</h3>
<p>Please click the button below to verify your email address </p>

<p>
  <a href="{{ route('verify',$account->email) }}">
    <button>Click here</button>
  </a>
</p>

<p>If you did not create an account, no further action is required.</p>
<p>Regards</p>
<p>NgoHieu</p>