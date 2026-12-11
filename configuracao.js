const sidebar=document.getElementById("sidebar");
    toggleSidebar=document.getElementById("toggleSidebar");
    toggleSidebar.addEventListener("click", function(){

        if (window.innerWidth <= 600) {
            sidebar.classList.toggle("open");
        }else{
            sidebar.classList.toggle("closed");
        }  
    })

    const definicaoButtons=document.querySelectorAll(".definicoes-menu button");

    const contentSections=document.querySelectorAll(".content-section");

    definicaoButtons.forEach(function(button){

        button.addEventListener("click",function(){

            definicaoButtons.forEach(function(btn){

                btn.classList.remove("selected");
            });

            button.classList.add("selected");

            const sectionId=button.getAttribute("data-section");

            contentdefinicoes.forEach(function(section){

                section.classList.remove("active");

            });

            document.getElementById(sectionId).classList.add("active");
        });
    });

    const saveButton=document.querySelector(".btn-save");
    saveButton.addEventListener("click",function(){
        alert("As alterações foram recebidas com sucesso!")
    })