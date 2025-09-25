const editBtn = document.getElementById('editBtn');
const updateBtn = document.getElementById('updateBtn');
const formElements = document.getElementById('userForm').elements;

editBtn.addEventListener('click', () => {
    for (let i = 0; i < formElements.length; i++) {
        if (formElements[i].type !== 'button' && formElements[i].type !== 'submit') {
            if (formElements[i].disabled === false) {
                formElements[i].disabled = true;
                updateBtn.disabled = true;
            } else {
                formElements[i].disabled = false;
                updateBtn.disabled = false;
            }
        }
    }
})