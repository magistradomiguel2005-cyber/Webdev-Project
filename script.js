var facts=[
"Pickleball was invented in 1965 on Bainbridge Island, Washington.",
"The non-volley zone is called the kitchen, 7 feet from the net.",
"A pickleball court is 20 x 44 feet, the same as a doubles badminton court.",
"Serves must be underhand, and games usually go to 11, win by 2.",
"Pickleball is played with a paddle and a plastic ball with holes."
];
var i=0;
var factText=document.getElementById("factText");

if(factText){
    setInterval(function(){
        factText.style.opacity=0;
        setTimeout(function(){
            i=(i+1)%facts.length;
            factText.textContent=facts[i];
            factText.style.opacity=1;
        },500);
    },5000);
}

var confirmForms=document.querySelectorAll(".confirm-form");
confirmForms.forEach(function(form){
    form.addEventListener("submit",function(e){
        if(!confirm("Are you sure?")){
            e.preventDefault();
        }
    });
});

var autoFields=document.querySelectorAll(".auto-submit");
autoFields.forEach(function(field){
    field.addEventListener("change",function(){
        field.form.submit();
    });
});
