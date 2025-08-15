function validateForm(){
    let user = document.getElementById("email").value.trim();
    let pass = document.getElementById("password").value.trim();
    
    if(user === "" || pass === ""){
        alert("Both field are needed.");
        return false;
    }

    return true;
}