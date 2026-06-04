function str_counter_input(count){
    if(event.target.value.length > count){
        event.target.value = event.target.value.slice(0, count)
    }
    document.getElementById(event.target.id+"_counter").innerText = event.target.value.length + " / " + count
}
document.querySelectorAll(".url_box input").forEach(item => {
    item.addEventListener("input",(event) => {
        let textInput = item.value ?? "";
        event.target.value = textInput.replace(/( |-)+/g,'-');
    })
})
document.querySelectorAll(".number_checker").forEach(item => {
    item.addEventListener("input",(event) => {
        let textInput = item.value ?? "";
        let value = extractEnglishNumbers(textInput);
        event.target.value = value;
    })
})
addEventListener("input",(event) => {
    if (event.target.className.includes('price_input')) {
        let item = event.target;
        let textInput = item.value ?? "";
        let value = extractEnglishNumbers(textInput);
        event.target.value = value;
        let elem = document.getElementById(event.target.id+'_span');
        if (value.length) {
            elem.innerText = Number(value).toLocaleString('en-US')+ " تومان";
        }else{
            elem.innerText = '';
        }
    }
})
addEventListener("focus",(event) => {
    if (event.target.className.includes('price_input')) {
        let textInput = item.value ?? "";
        let value = extractEnglishNumbers(textInput);
        event.target.value = value;
        let elem = document.getElementById(event.target.id+'_span');
        if (value.length) {
            elem.innerText = Number(value).toLocaleString('en-US')+ " تومان";
        }else{
            elem.innerText = '';
        }
    }
})
function extractEnglishNumbers(input) {
    const persianToEnglishMap = {
      '۰': '0', '۱': '1', '۲': '2', '۳': '3', '۴': '4',
      '۵': '5', '۶': '6', '۷': '7', '۸': '8', '۹': '9',
      '٠': '0', '١': '1', '٢': '2', '٣': '3', '٤': '4',
      '٥': '5', '٦': '6', '٧': '7', '٨': '8', '٩': '9',
    };

    // تبدیل اعداد فارسی و عربی به انگلیسی
    const converted = input.replace(/[۰-۹٠-٩]/g, (d) => persianToEnglishMap[d] || d);

    // حذف تمام کاراکترهای غیرعددی
    return converted.replace(/\D/g, '');
  }
function confirmDelete(message) {
    event.preventDefault();
    let url = event.target.href;
    Swal.fire({
      title: 'آیا مطمئن هستید؟',
      text: message, // پیام دلخواه
      icon: 'warning', // آیکن هشدار
      showCancelButton: true, // دکمه لغو
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'بله، حذف کن!',
      cancelButtonText: 'لغوش کن'
    }).then((result) => {
      if (result.isConfirmed) {
        // اگر کاربر تایید کرد
        let aTag = document.createElement('a');
        aTag.href = url;
        aTag.click();
      }
    });
  }
  function confirmLogOut() {
    event.preventDefault();
    let url = event.target.href;
    Swal.fire({
      title: 'آیا مطمئن هستید؟',
      text: 'ایا میخواهید از حساب کاربری خارج شوید ؟', // پیام دلخواه
      icon: 'warning', // آیکن هشدار
      showCancelButton: true, // دکمه لغو
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'بله، خروج!',
      cancelButtonText: 'نه'
    }).then((result) => {
      if (result.isConfirmed) {
        // اگر کاربر تایید کرد
        let aTag = document.createElement('a');
        aTag.href = url;
        aTag.click();
      }
    });
  }
