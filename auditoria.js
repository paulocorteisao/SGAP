const sidebar=document.getElementById("sidebar");
    toggleSidebar=document.getElementById("toggleSidebar");
    toggleSidebar.addEventListener("click", function(){

        if (window.innerWidth <= 600) {
            sidebar.classList.toggle("open");
        }else{
            sidebar.classList.toggle("closed");
        }  
    })

    