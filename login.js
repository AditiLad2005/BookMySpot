let signup = document.querySelector(".signup");
let login = document.querySelector(".login");
let slider = document.querySelector(".slider");
let formSection = document.querySelector(".form-section");
let loginBox = document.querySelector(".login-box");
let signupBox = document.querySelector(".signup-box");


signup.addEventListener("click", () => {
    slider.classList.add("moveslider");
    formSection.classList.add("form-section-move");
    loginBox.style.opacity = "0";
    signupBox.style.opacity = "1";
    signupBox.style.transform = "translateY(0)";
});


login.addEventListener("click", () => {
    slider.classList.remove("moveslider");
    formSection.classList.remove("form-section-move");
    signupBox.style.opacity = "0";
    loginBox.style.opacity = "1";
    loginBox.style.transform = "translateY(0)";
    
});

if($_SESSION['logged_in'] = true)
{
document.querySelector('.clkbtn').addEventListener('click', () => {
        
        // Redirect to the confirmation page or third page
        window.location.href = 'index.php';
    });
}













