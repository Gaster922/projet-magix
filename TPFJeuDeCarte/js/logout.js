window.addEventListener("load", () => {

    document.getElementById('logout').addEventListener('click', Logout);
    
});

const Logout = () => {

    fetch("logout.php", {})
    .then(response => response.json())
    .then(data=>{
        console.log(data);
        
    })
    window.location.href = "login.php";
    
}