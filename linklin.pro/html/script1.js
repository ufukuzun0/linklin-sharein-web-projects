// ilk sayfa için geçerli olan script
//sayfaya ilk tıklandığındaki bir yere gönderme ve gönderdiğini kayıt etme fonksiyon
var isclick=sessionStorage.getItem("isclick") ? sessionStorage.getItem("isclick") : false 
function ilktiklama(){
    isclick=true;
    sessionStorage.setItem("isclick",isclick);
    win=window.open("https://notorietyinflected.com/hkm9gi7mh?key=94c4a6be914c4fd9c4eb51e2ed150153","_blank")
    document.location.reload();
    
}
//eğer bir kere tıklandıysa artık bu özellik geçersiz olsun
if(isclick){
    document.body.removeAttribute("onclick")
}


//ilk sayfadaki butona tıklanınca yönlendirilecek yer
setTimeout(enablebutton,2000);
function enablebutton(){
    document.getElementById("butonum").style.pointerEvents="auto";
    document.getElementById("butonum").style.opacity="1";
}

console.log("script1.js yüklendi");
