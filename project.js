//login Page
let loginform = document.getElementById("login-form");
if (loginform) {
    loginform.addEventListener("submit", function (e) {
        let email = document.getElementById("login-email").value.trim();
        let pass = document.getElementById("login-password").value.trim();
        let error=document.getElementById("login-error");
        
        error.innerText = "";

        if (email === "") {
            e.preventDefault();
            error.innerText = "Email cannot be empty";
            return;
        }
        let emailpattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
        if (!emailpattern.test(email)) {
            e.preventDefault();
            error.innerText = "Please enter a valid email address";
            return;
        }
        if (pass === "") {
            e.preventDefault();
            error.innerText = "Password cannot be empty";
            return;
        }
    })
}


//Forgot Password
let resetpass = document.getElementById("reset-form");
if (resetpass) {
    resetpass.addEventListener("submit", function (e) {
        let email = document.getElementById("forgot-email").value.trim();
        let newpass = document.getElementById("new_password").value.trim();
        let confirm = document.getElementById("confirm_password").value.trim();
        let error=document.getElementById("reset-error");
        error.innerText="";
        
        if (email === "") {
            e.preventDefault();
            error.innerText = "Email cannot be empty";
            return;
        }
        let emailpattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
        if (!emailpattern.test(email)) {
            e.preventDefault();
            error.innerText = "Please enter a valid email address";
            return;

        }
        let pass_pattern=/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$%*?&]).{12,}$/;
        if(!pass_pattern.test(newpass)){
            e.preventDefault();
            error.innerText="Password must be minimum 12 character with one uppercase,one lowercase,number and special character.";
            return;
        }
        if(newpass!==confirm){
            e.preventDefault();
            error.innerText="Confirm Password does not match with new password";
            return;
        }
    })
}


//Submit Page js
let ComplaintForm = document.getElementById("complaint-form");
if (ComplaintForm) {
    ComplaintForm.addEventListener("submit", function (e) {
        let roll = document.getElementById("roll_num").value.trim();
        let erp = document.getElementById("erp_id").value.trim();
        let branch =document.getElementById("branch").value;
        let section = document.getElementById("section").value;
        let category = document.getElementById("category").value.trim();
        let complain = document.getElementById("complaint-text").value.trim();
        let proof = document.getElementById("proof");
        let error = document.getElementById("complaint-error");
        error.innerText = "";

        //Roll Number
        if (!/^\d{13}$/.test(roll)) {
            e.preventDefault();
            error.innerText = "Roll Number must be of 13 digit";
            return;
        }
        if (!/^[a-zA-Z0-9]+$/.test(erp)) {
            e.preventDefault();
            error.innerText = "ERP should be alpha numeric";
            return;
        }
        if (branch === "" || section === "" || category === "") {
            e.preventDefault();
            error.innerText = "Please Select a option";
            return;
        }
        if (complain.split("").length < 20) {
            e.preventDefault();
            error.innerText = "Complaint must be minimum of 20 words";
            return;
        }
        let prof = proof.files[0];
        if (!prof) {
            e.preventDefault();
            error.innerText = "Please Upload a file";
            return;
        }
        let allowedtypes = ["image/jpeg", "image/jpg", "image/png", "video/mp4"];
        if (!allowedtypes.includes(prof.type)) {
            e.preventDefault();
            error.innerText = "Only jpg jpeg png mp4 allowed";
            return;
        }
        let maxsize = 10 * 1024 * 1024
        if (prof.size > maxsize) {
            e.preventDefault();
            error.innerText = "File must be smaller than 10 mb";
            return;
        }


    });

}