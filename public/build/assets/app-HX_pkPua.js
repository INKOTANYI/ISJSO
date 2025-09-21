window.addEventListener("scroll",()=>{document.querySelectorAll(".stat-card").forEach(e=>{e.getBoundingClientRect().top<window.innerHeight-100&&e.classList.add("visible")})});
