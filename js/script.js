setInterval(() => {
            document.getElementById("clock").innerHTML = new Date();
        },1000);

document.getElementById("check-details").addEventListener("change", 
    function() {
    if (document.getElementById("check-details").checked) {
        document.getElementById("submit-report").disabled = false;
    } else {
        document.getElementById("submit-report").disabled = true;
    }
}
);

function copyAddress() {
    document.getElementById('perm-address').value = document.getElementById('address').value;
}