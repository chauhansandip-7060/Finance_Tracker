/*login*/

function validateLogin() {

    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();

    if (email == "") {
        alert("Please Enter Email");
        return false;
    }

    if (password == "") {
        alert("Please Enter Password");
        return false;
    }

    return true;
}



/* income*/
function validateIncome() {

    let source = document.getElementById("source").value.trim();
    let amount = document.getElementById("amount").value.trim();
    let date = document.getElementById("date").value.trim();

    if (source == "") {
        alert("Enter Income Source");
        return false;
    }

    if (amount == "") {
        alert("Enter Amount");
        return false;
    }

    if (date == "") {
        alert("Select Date");
        return false;
    }

    return true;
}


/*expense*/

function validateExpense() {

    let category = document.getElementById("category").value.trim();
    let amount = document.getElementById("amount").value.trim();
    let date = document.getElementById("date").value.trim();

    if (category == "") {
        alert("Enter Expense Category");
        return false;
    }

    if (amount == "") {
        alert("Enter Amount");
        return false;
    }

    if (date == "") {
        alert("Select Date");
        return false;
    }

    return true;
}


// create an acoount
function validateRegister() {
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();

    if (name == "") {
        alert("Enter Name");
        return false;
    }

    if (email == "") {
        alert("Enter Email");
        return false;
    }

    if (password.length < 4) {
        alert("Password must be at least 4 characters");
        return false;
    }

    return true;
}
/* forgot password */
function validateForgot() {

    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();

    if (email == "") {
        alert("Enter Email");
        return false;
    }

    if (password == "") {
        alert("Enter New Password");
        return false;
    }

    if (password.length < 4) {
        alert("Password must be at least 4 characters");
        return false;
    }

    return true;
}