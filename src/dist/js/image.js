let logoimage = document.getElementById("logo-image"),
    inputfile = document.getElementById("logo");
inputfile.onchange = function () {
    logoimage.src = URL.createObjectURL(inputfile.files[0]);
};
