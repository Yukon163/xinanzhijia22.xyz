var flag = [0, 0, 0];
function visable(){
    console.log(666)
    var ipt = document.getElementsByClassName('ipt');
    // var img_svg1 = document.getElementsByClassName('img_svg1');
    for (var i= 0; i< ipt.length; i++) {
        if (flag[i] == 0) {  //判断flag==0
            ipt[i].type = 'text';
            // img_svg1[i].src = '../img/open.png';
            flag[i] = 1; //赋值
        } else {
            ipt[i].type = 'password';
            // img_svg1[i].src = '../img/closed.png';
            flag[i] = 0; //赋值
        }
    }
    
}