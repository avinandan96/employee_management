function sort(){
        if(slide.style.width=="5%"&&body.style.width=="95%"&&hh.style.width=="95%"&&h.style.display=="none"){
            document.getElementById("slide").style.width="16.6%";
            document.getElementById("hh").style.width="83.3%";
            document.getElementById("body").style.width="83.3%";
            document.getElementById("h").style.display="block";
        }
        else{
            document.getElementById("slide").style.width="5%";
            document.getElementById("hh").style.width="95%";
            document.getElementById("body").style.width="95%";
            document.getElementById("h").style.display="none";
        }

      
      let s=document.getElementById("oo");
      let u=s.getElementsByTagName('li').length;
    
    for(let i=0;i<u;i++){
        if(document.getElementsByTagName('span')[i].style.display=="none")
        document.getElementsByTagName('span')[i].style.display="block";
      
      else
      document.getElementsByTagName('span')[i].style.display="none";
      
    }
}
    