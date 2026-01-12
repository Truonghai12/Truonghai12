<div marginwidth="0" marginheight="0" style="background-color:#f7f7f7;padding:0;text-align:center" bgcolor="#f7f7f7">
  <table width="100%" id="m_-2309156782542111013outer_wrapper" style="background-color:#f7f7f7" bgcolor="#f7f7f7">
    <tbody><tr>
      <td></td>
      <td width="600">
        <div id="m_-2309156782542111013wrapper" dir="ltr" style="margin:0 auto;padding:70px 0;width:100%;max-width:600px" width="100%">
          <font color="#888888">
            </font><table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%">
            <tbody><tr>
              <td align="center" valign="top">
                <div id="m_-2309156782542111013template_header_image">
                                    </div>
                <font color="#888888">
                  </font><font color="#888888">
                </font>
<table border="0" cellpadding="0" cellspacing="0" width="100%" id="m_-3304573784209301349template_container" style="background-color:#fff;border:1px solid #dedede;border-radius:3px" bgcolor="#fff">
  <tbody>
    <tr>
    <td align="center" valign="top">      
      <table border="0" cellpadding="0" cellspacing="0" width="100%" id="m_-3304573784209301349template_header" style="background-color:#383737;color:#fff;border-bottom:0;font-weight:bold;line-height:100%;vertical-align:middle;font-family:&quot;Helvetica Neue&quot;,Helvetica,Roboto,Arial,sans-serif;border-radius:3px 3px 0 0" bgcolor="#96588a">
        <tbody><tr>
          <td id="m_-3304573784209301349header_wrapper" style="padding:36px 48px;display:block">
            <h1 style="font-family:&quot;Helvetica Neue&quot;,Helvetica,Roboto,Arial,sans-serif;font-size:30px;font-weight:300;line-height:150%;margin:0;text-align:left;color:#fff;background-color:inherit" bgcolor="inherit">Hóa Đơn</h1>
          </td>
        </tr>
      </tbody>
    </table>    
    </td>
  </tr>
  <tr>
    <td align="center" valign="top">
      
      <font color="#888888">
        </font><font color="#888888">
      </font><table border="0" cellpadding="0" cellspacing="0" width="100%" id="m_-3304573784209301349template_body">
        <tbody><tr>
          <td valign="top" id="m_-3304573784209301349body_content" style="background-color:#fff" bgcolor="#fff">
            
            <font color="#888888">
              </font><font color="#888888">
            </font><table border="0" cellpadding="20" cellspacing="0" width="100%">
              <tbody><tr>
                <td valign="top" style="padding:48px 48px 32px">
                  <div id="m_-3304573784209301349body_content_inner" style="color:#636363;font-family:&quot;Helvetica Neue&quot;,Helvetica,Roboto,Arial,sans-serif;font-size:14px;line-height:150%;text-align:left" align="left">

{{-- <p style="margin:0 0 16px">Chào {{ $order->userDetail->first_name }}</p> --}}
  <p style="margin:0 0 16px">Chúng tôi đã nhận được đơn hàng mã #{{ $order->id }}, hiện tại đang được xác nhận</p>


  <h2 style="color:#383737;display:block;font-family:&quot;Helvetica Neue&quot;,Helvetica,Roboto,Arial,sans-serif;font-size:18px;font-weight:bold;line-height:130%;margin:0 0 18px;text-align:left">
  [Order #{{ $order->id }}] ({{ $order->created_at->format('d-m-Y') }})</h2>

  <div style="margin-bottom:40px">
    <table cellspacing="0" cellpadding="6" border="1" style="color:#636363;border:1px solid #e5e5e5;vertical-align:middle;width:100%;font-family:'Helvetica Neue',Helvetica,Roboto,Arial,sans-serif" width="100%">
      <thead>
        <tr>
          <th scope="col" style="color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px;text-align:left" align="left">Sản phẩm</th>
          <th scope="col" style="color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px;text-align:left" align="left">Số lượng</th>
          <th scope="col" style="color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px;text-align:left" align="left">Giá</th>
        </tr>
      </thead>
    <tbody>

      @php
          $total = 0;
      @endphp

      @foreach ($order->orderDetail as $orderDetail) 
        <tr>
            @php
              $total += $orderDetail->price * $orderDetail->quantity;
            @endphp
          <td style="color:#636363;border:1px solid #e5e5e5;padding:12px;text-align:left;vertical-align:middle;font-family:'Helvetica Neue',Helvetica,Roboto,Arial,sans-serif;word-wrap:break-word" align="left">
          {{ $orderDetail->product->name }}</td>
          <td style="color:#636363;border:1px solid #e5e5e5;padding:12px;text-align:left;vertical-align:middle;font-family:'Helvetica Neue',Helvetica,Roboto,Arial,sans-serif" align="left">
          {{ $orderDetail->quantity }}		</td>
          <td style="color:#636363;border:1px solid #e5e5e5;padding:12px;text-align:left;vertical-align:middle;font-family:'Helvetica Neue',Helvetica,Roboto,Arial,sans-serif" align="left">
          <span>{{ number_format($orderDetail->price,0,',','.')}}<span>vnd</span></span>		</td>
        </tr>
      @endforeach

    </tbody>
    <tfoot>
      <tr>
        <th scope="row" colspan="2" style="color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px;text-align:left;border-top-width:4px" align="left">Tổng giá:</th>
        <td style="color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px;text-align:left;border-top-width:4px" align="left"><span>{{ number_format( $total,0,',','.') }}<span>vnd</span></span></td>
      </tr>
      <tr>
        <th scope="row" colspan="2" style="color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px;text-align:left" align="left">Phí vận chuyển:</th>
        <td style="color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px;text-align:left" align="left">Miễn phí</td>
      </tr>
      <tr>
        <th scope="row" colspan="2" style="color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px;text-align:left" align="left">Phương thức vận chuyển:</th>
        <td style="color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px;text-align:left" align="left">{{ $order->payment_method }}</td>
      </tr>
      <tr>
        <th scope="row" colspan="2" style="color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px;text-align:left" align="left">Tổng tất cả:</th>
        <td style="color:#636363;border:1px solid #e5e5e5;vertical-align:middle;padding:12px;text-align:left" align="left"><span><strong>{{ number_format( $total,0,',','.') }}</strong></span><span>vnd</span></td>
      </tr>
    </tfoot>
    </table>
  </div>

  <table id="m_-3304573784209301349addresses" cellspacing="0" cellpadding="0" border="0" style="width:100%;vertical-align:top;margin-bottom:40px;padding:0" width="100%">
  <tbody><tr>
  {{-- <td valign="top" width="50%" style="text-align:left;font-family:'Helvetica Neue',Helvetica,Roboto,Arial,sans-serif;border:0;padding:0" align="left">
  <h2 style="color:#96588a;display:block;font-family:&quot;Helvetica Neue&quot;,Helvetica,Roboto,Arial,sans-serif;font-size:18px;font-weight:bold;line-height:130%;margin:0 0 18px;text-align:left">Địa điểm thanh toán</h2>

  <address style="padding:12px;color:#636363;border:1px solid #e5e5e5">{{ $order->userDetail->first_name }} {{ $order->userDetail->last_name }} 
  <br>T3-1008 Ancora Sungrand City Lương Yên<br>Ha Noi 110133<br>Vietnam									<br><a href="" style="color:#96588a;font-weight:normal;text-decoration:underline" target="_blank">{{ $order->userDetail->phone }}</a>													<br><a href="mailto:ngoxuanthao1958@gmail.com" target="_blank">{{ $order->user->email }}</a>							</address>
  </td> --}}
  <td valign="top" width="50%" style="text-align:left;font-family:'Helvetica Neue',Helvetica,Roboto,Arial,sans-serif;padding:0" align="left">
  <h2 style="color:#96588a;display:block;font-family:&quot;Helvetica Neue&quot;,Helvetica,Roboto,Arial,sans-serif;font-size:18px;font-weight:bold;line-height:130%;margin:0 0 18px;text-align:left">Địa điểm nhận hàng</h2>

  <address style="padding:12px;color:#636363;border:1px solid #e5e5e5">
    {{ $order->last_name }} {{ $order->first_name }}<br>{{ $order->address }}<br>Ha Noi 110133<br>Vietnam									</address>
  </td>
  </tr>
  </tbody>
</table>
  <p style="margin:0 0 16px">Cảm ơn khách hàng đã tin tưởng và sử dụng sản phẩm của chúng tôi!</p><font color="#888888">
    <a href="{{ route('order.verify',$token) }}" target="_blank">Nhấn vào đây để xác nhận đơn hàng</a>
                    </font></div><font color="#888888">
                  </font></td></tr></tbody></table><font color="#888888">
              
            </font></td></tr></tbody></table><font color="#888888">
        
      </font></td></tr></tbody></table>
              </td>
              </tr></tbody></table></div></td><td></td></tr></tbody></table></div>