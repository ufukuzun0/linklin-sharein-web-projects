//sayfaya ilk tıklandığındaki bir yere gönderme ve gönderdiğini kayıt etme fonksiyon
var isclick=sessionStorage.getItem("isclick") ? sessionStorage.getItem("isclick") : false 
function ilktiklama(){
    isclick=true;
    sessionStorage.setItem("isclick",isclick);
    win=window.open("https://notorietyinflected.com/mj8mw7bke?key=32473a2b21899068597ca0b894591374","_blank")
    document.location.reload();
    
}
//eğer bir kere tıklandıysa artık bu özellik geçersiz olsun
if(isclick){
    document.body.removeAttribute("onclick")
}


//şimdi sayacı oluşturucaz
if(isclick)
    for(var i=0 ; i<5;i++)
        setTimeout(saniye,1000+(i*1000))
    function saniye(){
        document.getElementById("sayac").innerHTML=Number(document.getElementById("sayac").innerHTML)-1
        //sayac 0 a eşit olduğunda butonu çalışır hale getir
        if(Number(document.getElementById("sayac").innerHTML)==0){
            document.getElementById("butonum").style.pointerEvents="auto";
            document.getElementById("butonum").style.opacity="1";
           
        }
    }

