//sayfaya ilk tıklandığındaki bir yere gönderme ve gönderdiğini kayıt etme fonksiyon
var isclick=sessionStorage.getItem("isclick") ? sessionStorage.getItem("isclick") : false 
function reklam(){
    isclick=true;
    sessionStorage.setItem("isclick",isclick);
    win=window.open("https://notorietyinflected.com/xfybxjvt?key=b354cbfc328b75c4ef1a4ab5cbaa57fc","_blank")
    document.location.reload();
    
    
}
//eğer bir kere tıklandıysa artık bu özellik geçersiz olsun
if(isclick){
    document.body.removeAttribute("onclick")
    document.getElementById("main").setAttribute("onclick","reklam2()")
}

var isclick2=sessionStorage.getItem("isclick2") ? sessionStorage.getItem("isclick2") : false 
function reklam2(){
    isclick2=true;
    sessionStorage.setItem("isclick2",isclick2);
    win=window.open("https://otieu.com/4/9550235","_blank")
    document.location.reload();
    
}
//eğer bir kere tıklandıysa artık bu özellik geçersiz olsun
if(isclick2){
    document.getElementById("main").removeAttribute("onclick")
}


function indirreklam(){
    win=window.open("https://notorietyinflected.com/xfybxjvt?key=b354cbfc328b75c4ef1a4ab5cbaa57fc","_blank")
    document.location.reload();
}

              
// adsterra yatay banner


