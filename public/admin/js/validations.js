const required = (id,msg) => {
    let elementInput = document.getElementById(id);
    if (!(elementInput.value ?? '').trim()) {
        messages(id,msg,'required','system')
        return false;
    }else{
        return true;
    }
}
const numeric = (id,msg) => {
    let elementInput = document.getElementById(id);
    if (!Number(elementInput.value ?? '')) {
        messages(id,msg,'numeric','system')
        return false;
    }else{
        return true;
    }
}
const digits = (id,msg,length) => {
    let elementInput = document.getElementById(id);
    if (!(elementInput.value.length == length)) {
        messages(id,msg,'numeric','system')
        return false;
    }else{
        return true;
    }
}
const messages = (id,msg,type,runType = 'system') => {
    let elem = document.getElementById(id);
    if (!document.querySelector(`.${id}-error-${type}`)) {
        elem.insertAdjacentHTML("afterend",`
        <p class="text-danger normal validation-error ${id}-error-${type} mt-3">${msg}</p>
    `) 
    }
    if (runType == 'system') {
        isSubmit = true
    }
}
