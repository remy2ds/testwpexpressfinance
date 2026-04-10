var la = 'fr-FR';
//ON DOM READY
jQuery(function($) {
     la = $('html').attr('lang');
//     console.log('Starting plugin');
     //TRY TO LAUNCH THE SIM OR THE SIM PH
     if(document.getElementById('sliderPHAmount')){
        //$('#SimM').dpiSimPH();
     }else{
        $('#SimM').dpiSim({mensuMode:'slybox'});
//        console.log('pouet');
     }
 
});

