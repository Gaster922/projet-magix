window.addEventListener("load", () => {

    document.getElementById('logoutButton').addEventListener('click', Logout);
    
});


const Logout = () => {

    fetch("logout.php", {})
    .then(response => response.json())
    .then(data=>{
        console.log(data);
        
    })
    window.location.href = "?logout=true";
    window.location.href = "login.php";
    console.log("test");
    
}