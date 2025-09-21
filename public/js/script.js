$(function() {
     $('#btnContinueNext').on('click', function () {
          // alert('#btnContinueNext');
          $('#uploadPaymentReceiptContainer').css('display', 'none');
          $('#createAppointmentContainer').css('display', 'none');
          $('#paymentContainer').css('display', 'block');
     });

     $('#btnReturnUploadPaymentReceiptContainer').on('click', function () {
          $('#paymentContainer').css('display', 'none');
          $('#uploadPaymentReceiptContainer').css('display', 'none');
          $('#createAppointmentContainer').css('display', 'block');
     });

     $('#btnContinueUploadPaymentReceipt').on('click', function () {
          $('#paymentContainer').css('display', 'none');
          $('#createAppointmentContainer').css('display', 'none');
          $('#uploadPaymentReceiptContainer').css('display', 'block');
     });

     $('#btnReturnPaymentContainer').on('click', function () {
          
          $('#createAppointmentContainer').css('display', 'none');
          $('#uploadPaymentReceiptContainer').css('display', 'none');
          $('#paymentContainer').css('display', 'block');
     });
});