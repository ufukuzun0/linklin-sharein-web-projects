// ilk sayfa için geçerli olan script
//ilk sayfadaki butona tıklanınca yönlendirilecek yer
setTimeout(enablebutton,2000);
function enablebutton(){
    document.getElementById("butonum").style.pointerEvents="auto";
    document.getElementById("butonum").style.opacity="1";
}


