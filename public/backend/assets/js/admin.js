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
    if ((keyCode === 190 || keyCode === 110) && inputValue.includes(".")) {
        event.preventDefault();
    }
}

$("#bank").select2({});

$("#selBank").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#configType").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#wgId").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#examId").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#examType").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#payMethod").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#country").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#state").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#payrights").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#statutory").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#union").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#nlc").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#aschool").select2({
    dropdownParent: $("#attendanceSheet"),
});

$("#asession").select2({
    dropdownParent: $("#attendanceSheet"),
});

$("#aexam").select2({
    dropdownParent: $("#attendanceSheet"),
});

$("#asubject").select2({
    dropdownParent: $("#attendanceSheet"),
});

$("#alga").select2({
    dropdownParent: $("#tradeRegAnalysis"),
});

$("#blga").select2({
    dropdownParent: $("#packingSchedule"),
});

$("#bschool").select2({
    dropdownParent: $("#packingSchedule"),
});

$("#bsession").select2({
    dropdownParent: $("#packingSchedule"),
});

$("#bexam").select2({
    dropdownParent: $("#packingSchedule"),
});

$("#bfocus").select2({
    dropdownParent: $("#packingSchedule"),
});

$("#cschool").select2({
    dropdownParent: $("#examinerScoresheet"),
});

$("#csession").select2({
    dropdownParent: $("#examinerScoresheet"),
});

$("#cexam").select2({
    dropdownParent: $("#examinerScoresheet"),
});

$("#cfocus").select2({
    dropdownParent: $("#examinerScoresheet"),
});

$("#dschool").select2({
    dropdownParent: $("#entryScheduleForm"),
});

$("#dsession").select2({
    dropdownParent: $("#entryScheduleForm"),
});

$("#dexam").select2({
    dropdownParent: $("#entryScheduleForm"),
});

$("#dfocus").select2({
    dropdownParent: $("#entryScheduleForm"),
});

$("#esession").select2({
    dropdownParent: $("#tradeRegAnalysis"),
});

$("#subject").select2({});
$("#exam").select2({});
$("#session").select2({});
$("#computation").select2({});
$("#school").select2({});

$(document).ready(function () {
    $("#example").DataTable({
        paging: true,
        searching: true,
        ordering: false,
        lengthMenu: [10, 25, 50, 100],
    });
});

$("#editRole").on("show.bs.offcanvas", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes
    var role = button.data("role"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this);
    // modal.find('.modal-body #myid').val(myid)
    offcanvas.find(".offcanvas-body #myid").val(myid);
    offcanvas.find(".offcanvas-body #role").val(role);
});

$("#editExamYear").on("show.bs.offcanvas", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes
    var year = button.data("year"); // Extract info from data-* attributes
    var regstatus = button.data("regstatus"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this);
    // modal.find('.modal-body #myid').val(myid)
    offcanvas.find(".offcanvas-body #myid").val(myid);
    offcanvas.find(".offcanvas-body #year").val(year);
    $("#regstatus")
        .select2({
            dropdownParent: $("#editExamYear"),
        })
        .val(regstatus)
        .trigger("change");
});

$("#viewExamType").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var exam = button.data("exam"); // Extract info from data-* attributes
    var code = button.data("code"); // Extract info from data-* attributes
    var minsubjects = button.data("minsubjects"); // Extract info from data-* attributes
    var maxsubjects = button.data("maxsubjects"); // Extract info from data-* attributes
    var fee = button.data("fee"); // Extract info from data-* attributes
    var datecreated = button.data("datecreated"); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var modal = $(this);
    document.getElementById("vexam").innerHTML = exam;
    document.getElementById("vexamcode").innerHTML = code;
    document.getElementById("vregfee").innerHTML = fee;
    document.getElementById("vminsubjects").innerHTML = minsubjects;
    document.getElementById("vmaxsubjects").innerHTML = maxsubjects;
    document.getElementById("vdatecreated").innerHTML = datecreated;
});

$("#editExamType").on("show.bs.offcanvas", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes
    var exam = button.data("exam"); // Extract info from data-* attributes
    var code = button.data("code"); // Extract info from data-* attributes
    var fee = button.data("fee"); // Extract info from data-* attributes
    var minsubjects = button.data("minsubjects"); // Extract info from data-* attributes
    var maxsubjects = button.data("maxsubjects"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this);
    // modal.find('.modal-body #myid').val(myid)
    offcanvas.find(".offcanvas-body #myid").val(myid);
    offcanvas.find(".offcanvas-body #exam").val(exam);
    offcanvas.find(".offcanvas-body #code").val(code);
    offcanvas.find(".offcanvas-body #fee").val(fee);
    offcanvas.find(".offcanvas-body #minsubjects").val(minsubjects);
    offcanvas.find(".offcanvas-body #maxsubjects").val(maxsubjects);
});

$("#editSubjectCategory").on("show.bs.offcanvas", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes
    var category = button.data("category"); // Extract info from data-* attributes
    var examTypeId = button.data("examtype"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this);
    // modal.find('.modal-body #myid').val(myid)
    offcanvas.find(".offcanvas-body #myid").val(myid);
    offcanvas.find(".offcanvas-body #category").val(category);
    $("#examTypeId")
        .select2({
            dropdownParent: $("#editSubjectCategory"),
        })
        .val(examTypeId)
        .trigger("change");
});

$("#editSubject").on("show.bs.offcanvas", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes
    var subject = button.data("subject"); // Extract info from data-* attributes
    var acronym = button.data("acronym"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this);
    // modal.find('.modal-body #myid').val(myid)
    offcanvas.find(".offcanvas-body #myid").val(myid);
    offcanvas.find(".offcanvas-body #subj").val(subject);
    offcanvas.find(".offcanvas-body #acronym").val(acronym);
});

$("#viewAdmin").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var surname = button.data("surname"); // Extract info from data-* attributes
    var firstname = button.data("firstname"); // Extract info from data-* attributes
    var othernames = button.data("othernames"); // Extract info from data-* attributes
    var email = button.data("email"); // Extract info from data-* attributes
    var phone = button.data("phone"); // Extract info from data-* attributes
    var workgroup = button.data("workgroup"); // Extract info from data-* attributes
    var payrollrights = button.data("payrollrights"); // Extract info from data-* attributes
    var role = button.data("role"); // Extract info from data-* attributes
    var datecreated = button.data("datecreated"); // Extract info from data-* attributes
    var photo = button.data("photo"); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var modal = $(this);
    document.getElementById("vsurname").innerHTML = surname;
    document.getElementById("vfirstname").innerHTML = firstname;
    document.getElementById("vothernames").innerHTML = othernames;
    document.getElementById("vemail").innerHTML = email;
    document.getElementById("vphone").innerHTML = phone;
    document.getElementById("vWorkgroup").innerHTML = workgroup;
    document.getElementById("vPayrollrights").innerHTML = payrollrights;
    document.getElementById("vrole").innerHTML = role;
    document.getElementById("vdatecreated").innerHTML = datecreated;
    document.getElementById("vphoto").src = photo;
});

$("#editAdmin").on("show.bs.offcanvas", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes
    var surname = button.data("surname"); // Extract info from data-* attributes
    var firstname = button.data("firstname"); // Extract info from data-* attributes
    var othernames = button.data("othernames"); // Extract info from data-* attributes
    var email = button.data("email"); // Extract info from data-* attributes
    var phone = button.data("phone"); // Extract info from data-* attributes
    var workgroup = button.data("workgroup"); // Extract info from data-* attributes
    var payrollrights = button.data("payrollrights"); // Extract info from data-* attributes
    var role = button.data("role"); // Extract info from data-* attributes
    var datecreated = button.data("datecreated"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this);
    // modal.find('.modal-body #myid').val(myid)
    offcanvas.find(".offcanvas-body #myid").val(myid);
    offcanvas.find(".offcanvas-body #surname").val(surname);
    offcanvas.find(".offcanvas-body #firstname").val(firstname);
    offcanvas.find(".offcanvas-body #othernames").val(othernames);
    offcanvas.find(".offcanvas-body #email").val(email);
    offcanvas.find(".offcanvas-body #phone").val(phone);
    $("#assignedrole")
        .select2({
            dropdownParent: $("#editAdmin"),
        })
        .val(role)
        .trigger("change");
    $("#assignedworkgroup")
        .select2({
            dropdownParent: $("#editAdmin"),
        })
        .val(workgroup)
        .trigger("change");
    $("#payrollrights")
        .select2({
            dropdownParent: $("#editAdmin"),
        })
        .val(payrollrights)
        .trigger("change");
});

$("#viewAdhocStaff").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var surname = button.data("surname"); // Extract info from data-* attributes
    var firstname = button.data("firstname"); // Extract info from data-* attributes
    var othernames = button.data("othernames"); // Extract info from data-* attributes
    var email = button.data("email"); // Extract info from data-* attributes
    var phone = button.data("phone"); // Extract info from data-* attributes
    var contactaddress = button.data("contactaddress"); // Extract info from data-* attributes
    var station = button.data("station"); // Extract info from data-* attributes
    var workgroup = button.data("workgroup"); // Extract info from data-* attributes
    var role = button.data("role"); // Extract info from data-* attributes
    var datecreated = button.data("datecreated"); // Extract info from data-* attributes
    var photo = button.data("photo"); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var modal = $(this);
    document.getElementById("vsurname").innerHTML = surname;
    document.getElementById("vfirstname").innerHTML = firstname;
    document.getElementById("vothernames").innerHTML = othernames;
    document.getElementById("vemail").innerHTML = email;
    document.getElementById("vphone").innerHTML = phone;
    document.getElementById("vdatecreated").innerHTML = datecreated;
    document.getElementById("vcontactaddress").innerHTML = contactaddress;
    document.getElementById("vstation").innerHTML = station;
    document.getElementById("vWorkgroup").innerHTML = workgroup;
    document.getElementById("vrole").innerHTML = role;
    document.getElementById("vphoto").src = photo;
});

$("#editWorkGroup").on("show.bs.offcanvas", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes
    var workgroup = button.data("workgroup"); // Extract info from data-* attributes
    var code = button.data("code"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this);
    // modal.find('.modal-body #myid').val(myid)
    offcanvas.find(".offcanvas-body #myid").val(myid);
    offcanvas.find(".offcanvas-body #workgroup").val(workgroup);
    offcanvas.find(".offcanvas-body #code").val(code);
});

$("#viewSchool").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var schoolname = button.data("schoolname"); // Extract info from data-* attributes
    var schoolcode = button.data("schoolcode"); // Extract info from data-* attributes
    var address = button.data("address"); // Extract info from data-* attributes
    var lgea = button.data("lgea"); // Extract info from data-* attributes
    var administrator = button.data("administrator"); // Extract info from data-* attributes
    var contactemail = button.data("contactemail"); // Extract info from data-* attributes
    var contactphone = button.data("contactphone"); // Extract info from data-* attributes
    var datecreated = button.data("datecreated"); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var modal = $(this);
    document.getElementById("vschoolname").innerHTML = schoolname;
    document.getElementById("vschoolcode").innerHTML = schoolcode;
    document.getElementById("vaddress").innerHTML = address;
    document.getElementById("vlgea").innerHTML = lgea;
    document.getElementById("vadministrator").innerHTML = administrator;
    document.getElementById("vcontactemail").innerHTML = contactemail;
    document.getElementById("vcontactphone").innerHTML = contactphone;
    document.getElementById("vdatecreated").innerHTML = datecreated;
});

$("#editSchool").on("show.bs.offcanvas", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes
    var schoolname = button.data("schoolname"); // Extract info from data-* attributes
    var schoolcode = button.data("schoolcode"); // Extract info from data-* attributes
    var address = button.data("address"); // Extract info from data-* attributes
    var lgea = button.data("lgea"); // Extract info from data-* attributes
    var administrator = button.data("administrator"); // Extract info from data-* attributes
    var contactemail = button.data("contactemail"); // Extract info from data-* attributes
    var contactphone = button.data("contactphone"); // Extract info from data-* attributes
    var datecreated = button.data("datecreated"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this);
    // modal.find('.modal-body #myid').val(myid)
    offcanvas.find(".offcanvas-body #myid").val(myid);
    offcanvas.find(".offcanvas-body #schoolname").val(schoolname);
    offcanvas.find(".offcanvas-body #schoolcode").val(schoolcode);
    offcanvas.find(".offcanvas-body #contactaddress").val(address);
    offcanvas.find(".offcanvas-body #administrator").val(administrator);
    offcanvas.find(".offcanvas-body #contactemail").val(contactemail);
    offcanvas.find(".offcanvas-body #contactphone").val(contactphone);
    $("#lgea")
        .select2({
            dropdownParent: $("#editSchool"),
        })
        .val(lgea)
        .trigger("change");
});

$("#viewExamRegistration").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var school = button.data("school"); // Extract info from data-* attributes
    var session = button.data("session"); // Extract info from data-* attributes
    var examtype = button.data("examtype"); // Extract info from data-* attributes
    var studentcount = button.data("studentcount"); // Extract info from data-* attributes
    var amountpayable = button.data("amountpayable"); // Extract info from data-* attributes
    var paymentstatus = button.data("paymentstatus"); // Extract info from data-* attributes
    var paymentmethod = button.data("paymentmethod"); // Extract info from data-* attributes
    var paymentreference = button.data("paymentreference"); // Extract info from data-* attributes
    var datecreated = button.data("datecreated"); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var modal = $(this);
    document.getElementById("vschool").innerHTML = school;
    document.getElementById("vsession").innerHTML = session;
    document.getElementById("vexamtype").innerHTML = examtype;
    document.getElementById("vstudentcount").innerHTML = studentcount;
    document.getElementById("vamountpayable").innerHTML = amountpayable;
    document.getElementById("vpaymentmethod").innerHTML = paymentmethod;
    document.getElementById("vpaymentstatus").innerHTML = paymentstatus;
    document.getElementById("vpaymentreference").innerHTML = paymentreference;
    document.getElementById("vdatecreated").innerHTML = datecreated;
});

$("#viewStudentData").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var examnumber = button.data("examnumber"); // Extract info from data-* attributes
    var filenumber = button.data("filenumber"); // Extract info from data-* attributes
    var studentclass = button.data("class"); // Extract info from data-* attributes
    var surname = button.data("surname"); // Extract info from data-* attributes
    var firstname = button.data("firstname"); // Extract info from data-* attributes
    var othernames = button.data("othernames"); // Extract info from data-* attributes
    var gender = button.data("gender"); // Extract info from data-* attributes
    var dob = button.data("dob"); // Extract info from data-* attributes
    var birthplace = button.data("birthplace"); // Extract info from data-* attributes
    var nationality = button.data("nationality"); // Extract info from data-* attributes
    var state = button.data("state"); // Extract info from data-* attributes
    var lga = button.data("lga"); // Extract info from data-* attributes
    var passport = button.data("passport"); // Extract info from data-* attributes
    var subject = button.data("subject"); // Extract info from data-* attributes
    var session = button.data("session"); // Extract info from data-* attributes
    var examtype = button.data("examtype"); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
    var modal = $(this);
    document.getElementById("vsession").innerHTML = session;
    document.getElementById("vexamtype").innerHTML = examtype;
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
});

$("#updateStudentData").on("show.bs.offcanvas", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes
    var filenumber = button.data("filenumber"); // Extract info from data-* attributes
    var studentclass = button.data("studentclass"); // Extract info from data-* attributes
    var surname = button.data("surname"); // Extract info from data-* attributes
    var firstname = button.data("firstname"); // Extract info from data-* attributes
    var othernames = button.data("othernames"); // Extract info from data-* attributes
    var gender = button.data("gender"); // Extract info from data-* attributes
    var birthplace = button.data("birthplace"); // Extract info from data-* attributes
    var lga = button.data("lga"); // Extract info from data-* attributes
    var dob = button.data("dob"); // Extract info from data-* attributes
    var nationality = button.data("nationality"); // Extract info from data-* attributes
    var city = button.data("state"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this);
    // modal.find('.modal-body #myid').val(myid)
    offcanvas.find(".offcanvas-body #myid").val(myid);
    offcanvas.find(".offcanvas-body #filenumber").val(filenumber);
    offcanvas.find(".offcanvas-body #surname").val(surname);
    offcanvas.find(".offcanvas-body #firstname").val(firstname);
    offcanvas.find(".offcanvas-body #othernames").val(othernames);
    offcanvas.find(".offcanvas-body #birthplace").val(birthplace);
    offcanvas.find(".offcanvas-body #lga").val(lga);
    offcanvas.find(".offcanvas-body #dob").val(dob);
    $("#studentclass")
        .select2({
            dropdownParent: $("#updateStudentData"),
        })
        .val(studentclass)
        .trigger("change");

    $("#gender")
        .select2({
            dropdownParent: $("#updateStudentData"),
        })
        .val(gender)
        .trigger("change");

    $("#nationality")
        .select2({
            dropdownParent: $("#updateStudentData"),
        })
        .val(nationality)
        .trigger("change");

    $("#city")
        .select2({
            dropdownParent: $("#updateStudentData"),
        })
        .val(city)
        .trigger("change");
});

$("#updateSubjectSelection").on("show.bs.offcanvas", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes
    var subject = button.data("subject"); // Extract info from data-* attributes
    var cascore = button.data("cascore"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this);
    // modal.find('.modal-body #myid').val(myid)
    offcanvas.find(".offcanvas-body #myid").val(myid);
    offcanvas.find(".offcanvas-body #subject").val(subject);
    offcanvas.find(".offcanvas-body #cascore").val(cascore);
});

$("#generateResource").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var modal = $(this);
    // modal.find('.modal-body #myid').val(myid)
    modal.find(".modal-body #myid").val(myid);
});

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

$("#updateAllowance").on("show.bs.offcanvas", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes
    var allowance = button.data("allowance"); // Extract info from data-* attributes
    var code = button.data("code"); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
    var offcanvas = $(this);
    offcanvas.find(".offcanvas-body #myid").val(myid);
    offcanvas.find(".offcanvas-body #allowance").val(allowance);
    offcanvas.find(".offcanvas-body #code").val(code);
});

$("#updateDeduction").on("show.bs.offcanvas", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes
    var deductionname = button.data("deductionname"); // Extract info from data-* attributes
    var deductioncode = button.data("deductioncode"); // Extract info from data-* attributes
    var statutory = button.data("statutory"); // Extract info from data-* attributes
    var union = button.data("union"); // Extract info from data-* attributes
    var contributenlc = button.data("contributenlc"); // Extract info from data-* attributes
    var configtype = button.data("configtype"); // Extract info from data-* attributes
    var amount = button.data("amount"); // Extract info from data-* attributes
    var percentage = button.data("percentage"); // Extract info from data-* attributes
    var bank = button.data("bank"); // Extract info from data-* attributes
    var accountname = button.data("accountname"); // Extract info from data-* attributes
    var accountnumber = button.data("accountnumber"); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this);
    offcanvas.find(".offcanvas-body #myid").val(myid);
    offcanvas.find(".offcanvas-body #deduction").val(deductionname);
    offcanvas.find(".offcanvas-body #uamount").val(amount);
    offcanvas.find(".offcanvas-body #upercentage").val(percentage);
    offcanvas.find(".offcanvas-body #code").val(deductioncode);
    offcanvas.find(".offcanvas-body #bank").val(bank);
    offcanvas.find(".offcanvas-body #accountname").val(accountname);
    offcanvas.find(".offcanvas-body #accountno").val(accountnumber);
    $("#bank")
        .select2({
            dropdownParent: $("#updateDeduction"),
        })
        .val(bank)
        .trigger("change");
    $("#dstatutory")
        .select2({
            dropdownParent: $("#updateDeduction"),
        })
        .val(statutory)
        .trigger("change");
    $("#dunion")
        .select2({
            dropdownParent: $("#updateDeduction"),
        })
        .val(union)
        .trigger("change");
    $("#dnlc")
        .select2({
            dropdownParent: $("#updateDeduction"),
        })
        .val(contributenlc)
        .trigger("change");
    $("#uconfigType")
        .select2({
            dropdownParent: $("#updateDeduction"),
        })
        .val(configtype)
        .trigger("change");
});

$("#configType").change(function () {
    var configType = $(this).val();
    if (configType == "Fixed") {
        $("#camo").css("display", "block");
        $("#amount").attr("required", true);
        $("#cper").css("display", "none");
        $("#percentage").removeAttr("required");
    } else if (configType == "Percentage") {
        $("#cper").css("display", "block");
        $("#percentage").attr("required", true);
        $("#camo").css("display", "none");
        $("#amount").removeAttr("required");
    } else {
        $("#camo").css("display", "none");
        $("#cper").css("display", "none");
        $("#amount").removeAttr("required");
        $("#percentage").removeAttr("required");
    }
});

$("#uconfigType").change(function () {
    var configType = $(this).val();
    if (configType == "Fixed") {
        $("#uamo").css("display", "block");
        $("#amount").attr("required", true);
        $("#uper").css("display", "none");
        $("#percentage").removeAttr("required");
    } else if (configType == "Percentage") {
        $("#uper").css("display", "block");
        $("#upercentage").attr("required", true);
        $("#uamo").css("display", "none");
        $("#uamount").removeAttr("required");
    } else {
        $("#uamo").css("display", "none");
        $("#uper").css("display", "none");
        $("#uamount").removeAttr("required");
        $("#upercentage").removeAttr("required");
    }
});
