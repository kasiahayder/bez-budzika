<html>

<!-- Mirrored from bez-budzika.blog.pl/komentarze/dodaj.php?nid=15584174 by HTTrack Website Copier/3.x [XR&CO'2010], Sat, 07 Apr 2012 17:59:23 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=iso-8859-2" /><!-- /Added by HTTrack -->
<head>
<title>bez-budzika - dodaj komentarz</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-2">
<link rel="stylesheet" href="http://bez-budzika.blog.pl/css/styl.css">
<script type="text/javascript">
<!--
var gemius_identifier = new String('zI466LQNSw34mlkJ7nJol6Q_TIRuQ7giJ5cKrR_qrcX.z7');
//-->
</script>
<script type="text/javascript" src="../../onet.hit.gemius.pl/gemius.js"></script>
<script language=javascript>
<!--
function onet () { return "" }
//-->
</script><script language=javascript1.2>
<!--
document.write (unescape ('%3cscript language=javascript1.2 '+ 'src="http://kropka.onet.pl/_s/onet.js/lite011.js"%3e%3c/script%3e'))
//-->
</script>
<script language=javascript>
<!--
document.write (unescape ('%3cimg name=kropka1 src="') + 'http://kropka.onet.pl/_s/kropka/1?RR='+ (new Date()).getTime() + onet('getInfo1','DV','blogpl/blogi/bez-budzika','DX','P,769,203069,PV,1.') + unescape ('" width=1 height=1 alt=""%3e%3cbr%3e'))
//-->
</script>
<noscript><img alt="" src="http://kropka.onet.pl/_s/kropka/1" width=1 height=1><br></noscript>
<!-- LTR.011R -->	  

</head>

<body>
<!-- belka -->
<script language="javascript">
function getWidth() {
  var myWidth = 0;
  if( typeof( window.innerWidth ) == 'number' ) {
cmyWidth='100%';
  } else if( document.documentElement && ( document.documentElement.clientWidth ) ) {
    myWidth = document.documentElement.clientWidth;
      cmyWidth = myWidth + 'px'; 
 } else if( document.body && ( document.body.clientWidth ) ) {
    myWidth = document.body.clientWidth;
      cmyWidth = myWidth + 'px';
}
  return cmyWidth;
}


function Get_Cookie( check_name ) {
    var a_all_cookies = document.cookie.split( ';' );
    var a_temp_cookie = '';
    var cookie_name = '';
    var cookie_value = '';
    var b_cookie_found = false;

    for ( i = 0; i < a_all_cookies.length; i++ )
    {
	a_temp_cookie = a_all_cookies[i].split( '=' );
	cookie_name = a_temp_cookie[0].replace(/^\s+|\s+$/g, '');
	if ( cookie_name == check_name )
	{
	    b_cookie_found = true;
	    if ( a_temp_cookie.length > 1 )
	    {
		cookie_value = unescape( a_temp_cookie[1].replace(/^\s+|\s+$/g, '') );
	    }
	    return cookie_value;
	    break;
	}
	a_temp_cookie = null;
	cookie_name = '';
    }
    if ( !b_cookie_found )
    {
	return null;
    }
}

var loginstring = 'Zaloguj się';
var loginhref = "http://admin.blog.pl/";
var akcja = "Załóż blog";
var akcjahref = "http://www.blog.pl/nowyblog.php";
if(Get_Cookie('blogpl')) { 
loginstring='Wyloguj się';
akcja = "Pisz bloga";
akcjahref = "http://admin.blog.pl/";
loginhref = "http://admin.blog.pl/?mod=logout";
}
var bodyRef = document.getElementsByTagName("body").item(0);
var htmlRef = document.getElementsByTagName("html").item(0);
var pierwszy = bodyRef.firstChild;
var mode=document.compatMode;
</script>
<div id="belka"><div style="background: none; margin: 0px; margin-bottom: 0px; height: 29px; width: 100%"><iframe name="belkafrm" frameborder="0" scrolling="no" style="width: 100%; height: 29px; margin: 0px; padding: 0px; overflow: hidden; border: 0px; display: block"  src="../belkaa20b.html?b=bez-budzika&amp;u=203069&amp;r=0"></iframe></div></div><script language="javascript">
var belka = document.getElementById('belka');
function resize()
{
 belka.style.width = getWidth();
}
window.onresize = resize;
belka.style.fontFamily='Verdana, Arial';
bodyRef.style.marginTop='29px';
bodyRef.style.width='auto';
bodyRef.style.height='auto';
bodyRef.style.position='relative';
bodyRef.style.top='0px';
bodyRef.style.paddingLeft='0px';
bodyRef.style.paddingRight='0px';
bodyRef.style.marginLeft='0px';
bodyRef.style.marginRight='0px';
belka.style.height='29px';
var szerokosc=getWidth();
belka.style.width=szerokosc;
belka.style.paddingTop='0px';
belka.style.paddingBottom='0px';
belka.style.paddingRight='0px';
belka.style.position='absolute';belka.style.top='-29px';belka.style.left='0px';
belka.style.right='0px';
belka.style.color='#000000';
belka.style.zIndex='999999';
belka.style.fontSize='11px';
belka.style.lineHeight='22px';


</script>
<script type="text/javascript" src="../../www.blog.pl/belka4.html">
</script>
<!-- koniec belki --><div align="center">

<h1>bez-budzika - dodaj komentarz</h1>

<form action="#" method="post" name="komentowanie" class="komentowanie">
<table width="300" align="center">
<tr><td>Imię lub ksywa:</td>
<td>
<input type="text" name="name" value="" maxlength="80" size="30">
</td>

<tr><td>eMail:</td>
<td><input type="text" name="email" value="" maxlength="50"
size="30"></td></tr>
<tr><td>tutaj wpisz ten kod: <strong>qjksd</strong></td><td> <input name="magic" type="text" id="www">
<input type="hidden" name="magicv" value="qjksd">
</td></tr>
<tr><td>Komentarz:</td></td>
<td><textarea name="message" cols=30 rows=15></textarea></td></tr>
</table>
<input type="hidden" name="nid" value="15584174">
<input type="hidden" name="edit" value="yes">
<input type="submit" value="Dodaj!" border=0>

</form>
</div>
<script type="text/javascript">
var gaJsHost = (("https:" == document.location.protocol) ? "https://ssl." : "http://www.");
document.write(unescape("%3Cscript src='" + gaJsHost + "google-analytics.com/ga.js' type='text/javascript'%3E%3C/script%3E"));
</script>
<script type="text/javascript">
try {
var pageTracker = _gat._getTracker("UA-7076317-10");
pageTracker._setDomainName(".blog.pl");
pageTracker._trackPageview();
} catch(err) {}</script>
<script>
var belka = document.getElementById('belkablogpl');
var ga = document.getElementById('google_adsense');
belka.style.display = 'block';
ga.style.display = 'block';
</script>
</body>

<!-- Mirrored from bez-budzika.blog.pl/komentarze/dodaj.php?nid=15584174 by HTTrack Website Copier/3.x [XR&CO'2010], Sat, 07 Apr 2012 17:59:23 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=iso-8859-2" /><!-- /Added by HTTrack -->
</html>
