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

$("#wgId").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#selBank").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#configType").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#month").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#year").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#group").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#rejecreason").select2({
    dropdownParent: $("#reviewerRejectPayroll"),
});

$("#rejecreason").select2({
    dropdownParent: $("#approverRejectPayroll"),
});

$("#rejecreason").select2({
    dropdownParent: $("#authorizerRejectPayroll"),
});

$("#role").select2({});

$("#paygroup").select2({});

$("#paymonth").select2({});

$("#payyear").select2({});

$("#location").select2({});

$("#documentTitle").select2({});

$("#bank").select2({});

$("#paymentType").select2({});

$("#gender").select2({});

$("#lifeStatus").select2({});

$("#lgao").select2({});

$("#lgar").select2({});

$("#classification").select2({});

$("#payrollStatus").select2({});

$("#nokRelationship").select2({});

$("#pensionerCategory").select2({});

$("#payrollStatus").select2({});

$("#statutory").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#union").select2({
    dropdownParent: $("#offcanvasRight"),
});

$("#nlc").select2({
    dropdownParent: $("#offcanvasRight"),
});

$(document).ready(function () {
    $("#example").DataTable({
        paging: true,
        searching: true,
        ordering: false,
        lengthMenu: [10, 25, 50, 100],
    });
});

$("#viewAdmin").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var surname = button.data("surname"); // Extract info from data-* attributes
    var firstname = button.data("firstname"); // Extract info from data-* attributes
    var othernames = button.data("othernames"); // Extract info from data-* attributes
    var email = button.data("email"); // Extract info from data-* attributes
    var phone = button.data("phone"); // Extract info from data-* attributes
    var role = button.data("role"); // Extract info from data-* attributes
    var location = button.data("location"); // Extract info from data-* attributes
    var datecreated = button.data("datecreated"); // Extract info from data-* attributes
    var photo = button.data("photo"); // Extract info from data-* attributes
    var payrollrights = button.data("payrollrights"); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var modal = $(this);
    document.getElementById("vsurname").innerHTML = surname;
    document.getElementById("vfirstname").innerHTML = firstname;
    document.getElementById("vothernames").innerHTML = othernames;
    document.getElementById("vemail").innerHTML = email;
    document.getElementById("vphone").innerHTML = phone;
    document.getElementById("vrole").innerHTML = role;
    document.getElementById("vlocation").innerHTML = location;
    document.getElementById("vdatecreated").innerHTML = datecreated;
    document.getElementById("vPayrollrights").innerHTML = payrollrights;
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
    var role = button.data("role"); // Extract info from data-* attributes
    var location = button.data("location"); // Extract info from data-* attributes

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
    $("#assignedloc")
        .select2({
            dropdownParent: $("#editAdmin"),
        })
        .val(location)
        .trigger("change");
});

$("#viewDocument").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var image = button.data("document"); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
    var modal = $(this);
    // modal.find('.modal-body #myid').val(myid)
    document.getElementById("image").src = image;
});

$("#uploadComment").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var comment = button.data("comment"); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
    var modal = $(this);
    // modal.find('.modal-body #myid').val(myid)
    document.getElementById("comment").innerHTML = comment;
});


$("#resolveUploadIssue").on("show.bs.offcanvas", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes
    var accountnumber = button.data("accountno"); // Extract info from data-* attributes
    var filenumber = button.data("fileno"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this);
    // modal.find('.modal-body #myid').val(myid)
    offcanvas.find(".offcanvas-body #myid").val(myid);
    offcanvas.find(".offcanvas-body #accountnumber").val(accountnumber);
    offcanvas.find(".offcanvas-body #filenumber").val(filenumber);
});

$("#viewAuthDetails").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var surname = button.data("surname"); // Extract info from data-* attributes
    var firstname = button.data("firstname"); // Extract info from data-* attributes
    var othernames = button.data("othernames"); // Extract info from data-* attributes
    var role = button.data("role"); // Extract info from data-* attributes
    var datecreated = button.data("datecreated"); // Extract info from data-* attributes
    var event = button.data("event"); // Extract info from data-* attributes
    var ip = button.data("ip"); // Extract info from data-* attributes
    var agent = button.data("agent"); // Extract info from data-* attributes
    var description = button.data("description"); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var modal = $(this);
    document.getElementById("vsurname").innerHTML = surname;
    document.getElementById("vfirstname").innerHTML = firstname;
    document.getElementById("vothernames").innerHTML = othernames;
    document.getElementById("vrole").innerHTML = role;
    document.getElementById("vdatecreated").innerHTML = datecreated;
    document.getElementById("vevent").innerHTML = event;
    document.getElementById("vdescription").innerHTML = description;
    document.getElementById("vip").innerHTML = ip;
    document.getElementById("vagent").innerHTML = agent;
});

$("#viewAuditDetails").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var surname = button.data("surname"); // Extract info from data-* attributes
    var firstname = button.data("firstname"); // Extract info from data-* attributes
    var othernames = button.data("othernames"); // Extract info from data-* attributes
    var role = button.data("role"); // Extract info from data-* attributes
    var datecreated = button.data("datecreated"); // Extract info from data-* attributes
    var event = button.data("event"); // Extract info from data-* attributes
    var ip = button.data("ip"); // Extract info from data-* attributes
    var agent = button.data("agent"); // Extract info from data-* attributes
    var model = button.data("table"); // Extract info from data-* attributes
    var newvalues = button.data("newrecord"); // Extract info from data-* attributes
    var oldvalues = button.data("oldrecord"); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var modal = $(this);
    document.getElementById("vsurname").innerHTML = surname;
    document.getElementById("vfirstname").innerHTML = firstname;
    document.getElementById("vothernames").innerHTML = othernames;
    document.getElementById("vrole").innerHTML = role;
    document.getElementById("vdatecreated").innerHTML = datecreated;
    document.getElementById("vevent").innerHTML = event;
    document.getElementById("vip").innerHTML = ip;
    document.getElementById("vagent").innerHTML = agent;
    document.getElementById("vmodel").innerHTML = model;
    document.getElementById("voldvalues").innerHTML = oldvalues;
    document.getElementById("vnewvalues").innerHTML = newvalues;
});

$("#viewRetiree").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var surname = button.data("surname"); // Extract info from data-* attributes
    var firstname = button.data("firstname"); // Extract info from data-* attributes
    // var othernames = button.data('othernames') // Extract info from data-* attributes
    var subhead = button.data("subhead"); // Extract info from data-* attributes
    var dob = button.data("dob"); // Extract info from data-* attributes
    var appointmentdate = button.data("appointmentdate"); // Extract info from data-* attributes
    var confirmationdate = button.data("confirmationdate"); // Extract info from data-* attributes
    var retirementdate = button.data("retirementdate"); // Extract info from data-* attributes
    var mda = button.data("mda"); // Extract info from data-* attributes
    var level = button.data("level"); // Extract info from data-* attributes
    var step = button.data("step"); // Extract info from data-* attributes
    var rank = button.data("rank"); // Extract info from data-* attributes
    var photo = button.data("photo"); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var modal = $(this);
    document.getElementById("vsubhead").innerHTML = subhead;
    document.getElementById("vsurname").innerHTML = surname;
    document.getElementById("vfirstname").innerHTML = firstname;
    // document.getElementById("vothernames").innerHTML = othernames;
    document.getElementById("vdob").innerHTML = dob;
    document.getElementById("vappointmentdate").innerHTML = appointmentdate;
    document.getElementById("vconfirmationdate").innerHTML = confirmationdate;
    document.getElementById("vretirementdate").innerHTML = retirementdate;
    document.getElementById("vmda").innerHTML = mda;
    document.getElementById("vstep").innerHTML = step;
    document.getElementById("vlevel").innerHTML = level;
    document.getElementById("vrank").innerHTML = rank;
    document.getElementById("vphoto").src = photo;
});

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
    offcanvas.find(".offcanvas-body #code").val(deductioncode);
    offcanvas.find(".offcanvas-body #uamount").val(amount);
    offcanvas.find(".offcanvas-body #upercentage").val(percentage);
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


$("#resolveAUploadIssue").on("show.bs.offcanvas", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes
    var fileno = button.data("fileno"); // Extract info from data-* attributes
    var tenure = button.data("tenure"); // Extract info from data-* attributes
    var amount = button.data("amount"); // Extract info from data-* attributes
    var percentage = button.data("percentage"); // Extract info from data-* attributes
    var allow = button.data("allowance"); // Extract info from data-* attributes
    var pensionerid = button.data("pensionerid"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this);
    // modal.find('.modal-body #myid').val(myid)
    offcanvas.find(".offcanvas-body #myid").val(myid);
    offcanvas.find(".offcanvas-body #fileno").val(fileno);
    offcanvas.find(".offcanvas-body #tenure").val(tenure);
    offcanvas.find(".offcanvas-body #amount").val(amount);
    offcanvas.find(".offcanvas-body #percentage").val(percentage);
    offcanvas.find(".offcanvas-body #pensionerid").val(pensionerid);
    $("#allowance")
        .select2({
            dropdownParent: $("#resolveAUploadIssue"),
        })
        .val(allow)
        .trigger("change");
});

$("#updateSchedule").on("show.bs.offcanvas", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes
    var schmonth = button.data("schmonth"); // Extract info from data-* attributes
    var schyear = button.data("schyear"); // Extract info from data-* attributes
    var startdate = button.data("startdate"); // Extract info from data-* attributes
    var closingdate = button.data("closingdate"); // Extract info from data-* attributes
    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var offcanvas = $(this);
    offcanvas.find(".offcanvas-body #myid").val(myid);
    offcanvas.find(".offcanvas-body #startdate").val(startdate);
    offcanvas.find(".offcanvas-body #closingdate").val(closingdate);
    $("#schmonth")
        .select2({
            dropdownParent: $("#updateSchedule"),
        })
        .val(schmonth)
        .trigger("change");
    $("#schyear")
        .select2({
            dropdownParent: $("#updateSchedule"),
        })
        .val(schyear)
        .trigger("change");
});

$("#reviewerRejectPayroll").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var modal = $(this);
    // modal.find('.modal-body #myid').val(myid)
    modal.find(".modal-body #myid").val(myid);
});

$("#approverRejectPayroll").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var modal = $(this);
    // modal.find('.modal-body #myid').val(myid)
    modal.find(".modal-body #myid").val(myid);
});

$("#authorizerRejectPayroll").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var myid = button.data("myid"); // Extract info from data-* attributes

    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.

    var modal = $(this);
    // modal.find('.modal-body #myid').val(myid)
    modal.find(".modal-body #myid").val(myid);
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
