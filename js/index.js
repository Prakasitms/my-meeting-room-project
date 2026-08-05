
// selectors
const themeToggleBtn = document.querySelector('.checkbox');

// state
const theme = localStorage.getItem('theme');

// on mount
theme && document.body.classList.add(theme);

// handlers
const handleThemeToggle = () => {
  document.body.classList.toggle('dark');
  if (document.body.classList.contains('dark')) {
    localStorage.setItem('theme', 'dark');
  } else {
    localStorage.removeItem('theme');
  }
};

// events
themeToggleBtn.addEventListener('click', handleThemeToggle);


//checked

function save() {	
	var checkbox = document.getElementById("theme-toggle");
    localStorage.setItem("theme-toggle", checkbox.checked);	
}

//for loading
var checked = JSON.parse(localStorage.getItem("theme-toggle"));
    document.getElementById("theme-toggle").checked = checked;


    let arrow = document.querySelectorAll(".arrow");
    for (var i = 0; i < arrow.length; i++) {
      arrow[i].addEventListener("click", (e)=>{
     let arrowParent = e.target.parentElement.parentElement;//selecting main parent of arrow
     arrowParent.classList.toggle("showMenu");
      });
    }

    let sidebar = document.querySelector(".sidebar");
    let sidebarBtn = document.querySelector(".bx-menu");
    console.log(sidebarBtn);
    sidebarBtn.addEventListener("click", ()=>{
      sidebar.classList.toggle("close");
    });
        
    window.addEventListener('resize', () => {
      if (window.innerWidth < 768) {
    
        sidebar.classList.add("close");
          
      } else {
        sidebar.classList.remove("close");
        
      }
    
  });

