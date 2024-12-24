function allowOnlyNumbersAndDecimal(event) {
    const keyCode = event.keyCode ? event.keyCode : event.which;
    const inputValue = event.target.value;

    // Allow numbers (0-9), one decimal point, Backspace, Delete, and Arrow keys
    if (
        (keyCode < 48 || keyCode > 57) && // Top row numbers
        (keyCode < 96 || keyCode > 105) && // Numpad numbers
        keyCode !== 46 && // Delete key
        keyCode !== 8 && // Backspace key
        keyCode !== 190 && // Decimal point
        keyCode !== 110 && // Numpad decimal point
        (keyCode < 37 || keyCode > 40) // Arrow keys
    ) {
        event.preventDefault();
    }

    // Prevent more than one decimal point
    if ((keyCode === 190 || keyCode === 110) && inputValue.includes('.')) {
        event.preventDefault();
    }
}

$('#examId').select2({
    dropdownParent: $('#offcanvasRight')
});


$('#examType').select2({
    dropdownParent: $('#offcanvasRight')
});

$('#payMethod').select2({
    dropdownParent: $('#offcanvasRight')
});

$('#country').select2({
    dropdownParent: $('#offcanvasRight')
});

$('#state').select2({
    dropdownParent: $('#offcanvasRight')
});

$('#subject').select2({});

$(document).ready(function() {
    $('#example').DataTable({
        paging: true,
        searching: true,
        ordering: false,
        lengthMenu: [10, 25, 50, 100],
    });
});




$('#viewExamRegistration').on('show.bs.modal', function(event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var session = button.data('session') // Extract info from data-* attributes
    var examtype = button.data('examtype') // Extract info from data-* attributes
    var studentcount = button.data('studentcount') // Extract info from data-* attributes
    var amountpayable = button.data('amountpayable') // Extract info from data-* attributes
    var paymentstatus = button.data('paymentstatus') // Extract info from data-* attributes
    var paymentmethod = button.data('paymentmethod') // Extract info from data-* attributes
    var paymentreference = button.data('paymentreference') // Extract info from data-* attributes
    var datecreated = button.data('datecreated') // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var modal = $(this)
    document.getElementById("vsession").innerHTML = session;
    document.getElementById("vexamtype").innerHTML = examtype;
    document.getElementById("vstudentcount").innerHTML = studentcount;
    document.getElementById("vamountpayable").innerHTML = amountpayable;
    document.getElementById("vpaymentmethod").innerHTML = paymentmethod;
    document.getElementById("vpaymentstatus").innerHTML = paymentstatus;
    document.getElementById("vpaymentreference").innerHTML = paymentreference;
    document.getElementById("vdatecreated").innerHTML = datecreated;
})

$('#viewStudentData').on('show.bs.modal', function(event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var examnumber = button.data('examnumber') // Extract info from data-* attributes
    var filenumber = button.data('filenumber') // Extract info from data-* attributes
    var studentclass = button.data('class') // Extract info from data-* attributes
    var surname = button.data('surname') // Extract info from data-* attributes
    var firstname = button.data('firstname') // Extract info from data-* attributes
    var othernames = button.data('othernames') // Extract info from data-* attributes
    var gender = button.data('gender') // Extract info from data-* attributes
    var dob = button.data('dob') // Extract info from data-* attributes
    var birthplace = button.data('birthplace') // Extract info from data-* attributes
    var nationality = button.data('nationality') // Extract info from data-* attributes
    var state = button.data('state') // Extract info from data-* attributes
    var lga = button.data('lga') // Extract info from data-* attributes
    var passport = button.data('passport') // Extract info from data-* attributes
    var subject = button.data('subject') // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
    var modal = $(this)
    document.getElementById("vexamnumber").innerHTML = examnumber;
    document.getElementById("vfilenumber").innerHTML = filenumber;
    document.getElementById("vclass").innerHTML = studentclass;
    document.getElementById("vsurname").innerHTML = surname;
    document.getElementById("vfirstname").innerHTML = firstname;
    document.getElementById("vothernames").innerHTML = othernames;
    document.getElementById("vgender").innerHTML = gender;
    document.getElementById("vdob").innerHTML = dob;
    document.getElementById("vbirthplace").innerHTML = birthplace;
    document.getElementById("vnationality").innerHTML = nationality;
    document.getElementById("vstate").innerHTML = state;
    document.getElementById("vlga").innerHTML = lga;
    document.getElementById("vphoto").src = passport;
    document.getElementById("vsubject").innerHTML = subject;
})


$('#updateStudentData').on('show.bs.offcanvas', function(event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var myid = button.data('myid') // Extract info from data-* attributes
    var filenumber = button.data('filenumber') // Extract info from data-* attributes
    var studentclass = button.data('studentclass') // Extract info from data-* attributes
    var surname = button.data('surname') // Extract info from data-* attributes
    var firstname = button.data('firstname') // Extract info from data-* attributes
    var othernames = button.data('othernames') // Extract info from data-* attributes
    var gender = button.data('gender') // Extract info from data-* attributes
    var birthplace = button.data('birthplace') // Extract info from data-* attributes
    var lga = button.data('lga') // Extract info from data-* attributes
    var dob = button.data('dob') // Extract info from data-* attributes
    var nationality = button.data('nationality') // Extract info from data-* attributes
    var city = button.data('state') // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this)
    // modal.find('.modal-body #myid').val(myid)
    offcanvas.find('.offcanvas-body #myid').val(myid)
    offcanvas.find('.offcanvas-body #filenumber').val(filenumber)
    offcanvas.find('.offcanvas-body #surname').val(surname)
    offcanvas.find('.offcanvas-body #firstname').val(firstname)
    offcanvas.find('.offcanvas-body #othernames').val(othernames)
    offcanvas.find('.offcanvas-body #birthplace').val(birthplace)
    offcanvas.find('.offcanvas-body #lga').val(lga)
    offcanvas.find('.offcanvas-body #dob').val(dob)
    $('#studentclass').select2({
        dropdownParent: $('#updateStudentData'),
    }).val(studentclass).trigger('change');

    $('#gender').select2({
        dropdownParent: $('#updateStudentData'),
    }).val(gender).trigger('change');

    $('#nationality').select2({
        dropdownParent: $('#updateStudentData'),
    }).val(nationality).trigger('change');

    $('#city').select2({
        dropdownParent: $('#updateStudentData'),
    }).val(city).trigger('change');
})

$('#updateSubjectSelection').on('show.bs.offcanvas', function(event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var myid = button.data('myid') // Extract info from data-* attributes
    var subject = button.data('subject') // Extract info from data-* attributes
    var cascore = button.data('cascore') // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this)
    // modal.find('.modal-body #myid').val(myid)
    offcanvas.find('.offcanvas-body #myid').val(myid)
    offcanvas.find('.offcanvas-body #subject').val(subject)
    offcanvas.find('.offcanvas-body #cascore').val(cascore)
})

function validateInput(event) {
    const input = event.target;
    let value = input.value;

    // Remove commas from the input value
    value = value.replace(/,/g, "");

    // Regular expression to match non-numeric and non-decimal characters
    const nonNumericDecimalRegex = /[^0-9.]/g;

    if (nonNumericDecimalRegex.test(value)) {
        // If non-numeric or non-decimal characters are found, remove them from the input value
        value = value.replace(nonNumericDecimalRegex, "");
    }

    // Ensure there is only one decimal point in the value
    const decimalCount = value.split(".").length - 1;
    if (decimalCount > 1) {
        value = value.replace(/\./g, "");
    }

    // Assign the cleaned value back to the input field
    input.value = value;
}
