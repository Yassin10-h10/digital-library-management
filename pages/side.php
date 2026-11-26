<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sidebar Pro Max</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial;
    background:#0f172a;
    color:white;
    overflow-x:hidden;
}

.toggle-btn{
    position:fixed;
    top:15px;
    left:15px;
    width:45px;
    height:45px;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#1e293b;
    border-radius:10px;
    cursor:pointer;
    z-index:1001;
    transition:0.3s;
}

.toggle-btn:hover{
    background:#2563eb;
}

.sidebar{
    position:fixed;
    top:0;
    left:0;
    width:240px;
    height:100vh;
    background:rgba(30,41,59,0.95);
    backdrop-filter:blur(12px);
    padding:20px 10px;
    transition:0.35s ease;
    overflow:hidden;
}
.sidebar.collapsed{
    width:70px;
}
.sidebar h2{
    text-align:center;
    margin-bottom:25px;
    color:#38bdf8;
    font-size:18px;
}
.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:12px;
    margin:8px 0;
    border-radius:10px;
    text-decoration:none;
    color:#cbd5e1;
    transition:0.3s;
    position:relative;
}

.sidebar a i{
    min-width:20px;
    text-align:center;
}

.sidebar a span{
    transition:0.3s;
    white-space:nowrap;
}

.sidebar.collapsed a span{
    display:none;
}

.sidebar a:hover{
    background:#2563eb;
    color:white;
    transform:translateX(5px);
}

.sidebar a.active{
    background:#2563eb;
    color:white;
}

.sidebar a.active::before{
    content:"";
    position:absolute;
    left:0;
    top:10%;
    width:4px;
    height:80%;
    background:#38bdf8;
    border-radius:5px;
}

.sidebar.collapsed a:hover::after{
    content:attr(data-title);
    position:absolute;
    left:80px;
    background:#1e293b;
    padding:6px 10px;
    border-radius:8px;
    white-space:nowrap;
    font-size:13px;
}


.main-content{
    margin-left:240px;
    padding:30px;
    transition:0.35s ease;
}

.main-content.full{
    margin-left:70px;
}


@media(max-width:768px){

    .sidebar{
        transform:translateX(-100%);
    }

    .sidebar.show{
        transform:translateX(0);
    }

    .main-content{
        margin-left:0;
    }
}

</style>

</head>

<body>

<div class="toggle-btn" onclick="toggleSidebar()">
    <i class="fa fa-bars"></i>
</div>

<div class="sidebar" id="sidebar">

    <h2>📚</h2>

    <a href="choisire.php"
       data-title="Ajouter"
       class="<?= basename($_SERVER['PHP_SELF'])=='choisire.php' ? 'active' : '' ?>">
       <i class="fa fa-plus"></i>
       <span>Ajouter</span>
    </a>

    <a href="modifier.php"
       data-title="Modifier"
       class="<?= basename($_SERVER['PHP_SELF'])=='modifier.php' ? 'active' : '' ?>">
       <i class="fa fa-pen"></i>
       <span>Modifier</span>
    </a>

    <a href="lister.php"
       data-title="Lister"
       class="<?= basename($_SERVER['PHP_SELF'])=='lister.php' ? 'active' : '' ?>">
       <i class="fa fa-list"></i>
       <span>Lister</span>
    </a>

    <a href="supprimer.php"
       data-title="Supprimer"
       class="<?= basename($_SERVER['PHP_SELF'])=='supprimer.php' ? 'active' : '' ?>">
       <i class="fa fa-trash"></i>
       <span>Supprimer</span>
    </a>
   <a href="menu1.php"
       data-title="back"
       class="<?= basename($_SERVER['PHP_SELF'])=='menu1.php' ? 'active' : '' ?>">
       <span>&#8592;back</span>
    </a>

</div>

<script>

function toggleSidebar(){

    let sidebar = document.getElementById("sidebar");

    if(window.innerWidth <= 768){
        sidebar.classList.toggle("show");
    }else{
        sidebar.classList.toggle("collapsed");
    }
}
const form = document.getElementById("contactForm");
const success = document.getElementById("successMessage");

form.addEventListener("submit", function(e){

e.preventDefault();

success.style.display = "block";

form.reset();

setTimeout(()=>{
success.style.display = "none";
},4000);

});

</script>

</body>
</html>