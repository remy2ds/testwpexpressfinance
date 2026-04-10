// the semi-colon before function invocation is a safety net against concatenated
// scripts and/or other plugins which may not be closed properly.
;( function( $, window, document, undefined ) {

	"use strict";

		// undefined is used here as the undefined global variable in ECMAScript 3 is
		// mutable (ie. it can be changed by someone else). undefined isn't really being
		// passed in so we can ensure the value of it is truly undefined. In ES5, undefined
		// can no longer be modified.

		// window and document are passed through as local variables rather than global
		// as this (slightly) quickens the resolution process and can be more efficiently
		// minified (especially when both are regularly referenced in your plugin).

		// Create the defaults once
        var monthTranslate = [];
        monthTranslate["fr-BE"] = " mois";
        monthTranslate["fr-FR"] = " mois";
        monthTranslate["nl-NL"] = " maanden";
        monthTranslate["pt-LU"] = " mês";
        monthTranslate["en-LU"] = " month";
        monthTranslate["lb-LU"] = " mount";
        
         var yearTranslate = [];
        yearTranslate["fr-BE"] = " ans";
        yearTranslate["fr-FR"] = " ans";
        yearTranslate["nl-NL"] = " jaaren";
        yearTranslate["pt-LU"] = " anos";
        yearTranslate["en-LU"] = " years";
        yearTranslate["lb-LU"] = " Joer";
        
        var tauxTranslate = [];
        tauxTranslate['fr-FR'] = 'Taux débiteur';
        tauxTranslate['nl-NL'] = 'Tarief';
        
        var taegTranslate = [];
        taegTranslate['fr-FR'] = 'TAEG';
        taegTranslate['nl-NL'] = 'JKP';
        
        var voirPlusTranslate = [];
        voirPlusTranslate['fr-FR'] = 'Voir plus';
        voirPlusTranslate['nl-NL'] = 'Zie meer';
        
		var pluginName = "dpiSim",
			defaults = {
                prodDomain:"",
				rootDomain:"www.expressfinance.lu",
                funnelDomain:"demande.expressfinance.be",
                typePret:'PAT',
                lang:'fr-BE',
                choiceSelectID:'simCho',
                mensuMode:"normal",
                isMobile : true
                                
			},
            translation = {
                month : monthTranslate,
                year : yearTranslate,
                taux : tauxTranslate,
                taeg : taegTranslate,
                voirPlus : voirPlusTranslate
            };
            
        var self;

		// The actual plugin constructor
		function dpiSim ( element, options ) {
			this.element = element;

			// jQuery has an extend method which merges the contents of two or
			// more objects, storing the result in the first object. The first object
			// is generally empty as we don't want to alter the default options for
			// future instances of the plugin
			this.settings = $.extend( {}, defaults, options );
                        
            
			this._defaults = defaults;
			this._name = pluginName;
                        self = this;
			this.init();
		}

		// Avoid Plugin.prototype conflicts
		$.extend( dpiSim.prototype, {
			init: function() {

				// Place initialization logic here
				// You already have access to the DOM element and
				// the options via the instance, e.g. this.element
				// and this.settings
				// you can add more functions like the one below and
				// call them like the example below
                                this.settings.lang = $('html').attr('lang');
                                this.settings.langPrefix = this.settings.lang.substr(0, 2);
                                this.lang = this.settings.langPrefix;
                                /*if(this.settings.langPrefix == 'fr'){
                                      this.settings.langPrefix = '';
                                    if(this.settings.rootDomain == this.settings.prodDomain){
                                          this.settings.langPrefix = 'www.';
                                    }
                                }else{
                                    this.settings.langPrefix += ".";
                                }*/
                                this.settings.langPrefix = this.settings.langPrefix.replace('lb', 'lu');
                                //this.settings.rootDomainUrl = 'https://'+this.settings.langPrefix+this.settings.rootDomain;
                                this.settings.rootDomainUrl = 'https://'+this.settings.rootDomain;
                                this.settings.funnelDomainUrl = 'https://'+this.settings.funnelDomain;
                                this.settings.simulateurParams = new Object();
                                
                                this.settings.$frame = '';
                                this.settings.$selectableUI = '';
                                this.settings.hadSelected = '';
                                
//                                console.log(this.settings);
                                
                                //INIT SIM CHOICE
                                //console.log($('#'+this.settings.choiceSelectID));
                                if(document.getElementById(this.settings.choiceSelectID)){
                                    //console.log('Coucou1');
                                    this.initSimChoice();
                                }else{
                                    //console.log('Coucou2');
                                    this.initSimWithoutChoice();
                                }
                                self = this;
                
			},
            //UTILITAIRE
            format: function(valeur) {
                // formate un chiffre avec 'decimal' chiffres aprÃ¨s la virgule et un s
                var deci = Math.round(Math.pow(10, 2) * (Math.abs(valeur) - Math.floor(Math.abs(valeur))));
                var val = Math.floor(Math.abs(valeur));
                if ((2 == 0) || (deci == Math.pow(10, 2))) {
                    val = Math.floor(Math.abs(valeur));
                    deci = 0;
                }
                var val_format = val + "";
                var nb = val_format.length;
                for (var i = 1; i < 4; i++) {
                    if (val >= Math.pow(10, (3 * i))) {
                        val_format = val_format.substring(0, nb - (3 * i)) + "." + val_format.substring(nb - (3 * i));
                    }
                }
                if (2 > 0) {
                    var decim = "";
                    for (var j = 0; j < (2 - deci.toString().length); j++) {
                        decim += "0";
                    }
                    deci = decim + deci.toString();
                    val_format = val_format + "," + deci;
                }
                if (parseFloat(valeur) < 0) {
                    val_format = "-" + val_format;
                }
                return val_format;
            },
            // formule mensualite
            mensualite: function(mnt,dur,taeg){
                var dur12=dur/12;
                var t100=taeg/100;
                var t101=1+t100;
                var d12=1/12;
                var buf1=Math.pow(t101,d12);
                var buf2=Math.pow( 1/t101,dur12 );
                var mens=(mnt*(buf1-1))/(1-buf2),ag=(mens*dur)-mnt;
                //var tauxc=(ag*100)/(mnt*dur);
                return Math.floor(mens*100)/100;
            },
            scaleFactorDyn : function(val) {

                if( val <= self.settings.simulateurParams.scaleParamsB ){
                    
                    self.settings.simulateurParams.scaleFactor = self.settings.simulateurParams.scaleParamsA / self.settings.simulateurParams.scaleParamsB ;   // 50000/80000 = 0.625;
                   //console.log(self.settings.simulateurParams.scaleFactor);
                    self.settings.simulateurParams.scaleEndValue = (val * self.settings.simulateurParams.scaleFactor > self.settings.simulateurParams.minAmout) ? val * self.settings.simulateurParams.scaleFactor : self.settings.simulateurParams.minAmout;
                    self.settings.simulateurParams.scaleEndValue =   ( Math.round( self.settings.simulateurParams.scaleEndValue / self.settings.simulateurParams.stepMoney )  ) * self.settings.simulateurParams.stepMoney ;
            
                }else{
                    
                    self.settings.simulateurParams.scaleFactor3 = self.settings.simulateurParams.scaleFactor + ( (val - self.settings.simulateurParams.scaleParamsB ) * self.settings.simulateurParams.scaleFactor2);
                    //console.log(self.settings.simulateurParams.scaleFactor3);
                    self.settings.simulateurParams.scaleEndValue = val * self.settings.simulateurParams.scaleFactor3 ;
                    self.settings.simulateurParams.scaleEndValue =   ( Math.round( self.settings.simulateurParams.scaleEndValue / self.settings.simulateurParams.stepMoney )  ) * self.settings.simulateurParams.stepMoney ;
                    ////targetMontant.html(  "<span class='val'>"+ format(scaleEndValue) +" €</span>" );
                }
                
                return self.settings.simulateurParams.scaleEndValue;
            },
            scaleFactorDynInvert : function(se) {
                var val = se / self.settings.simulateurParams.scaleFactor;
                if(self.settings.simulateurParams.scaleFactor2 !== 0){
                     if(se > self.settings.simulateurParams.scaleParamsA){
                    
                    //0.625 + 0.375 = 1
                    var scaleFactorTMP = (1-self.settings.simulateurParams.scaleFactor) / (self.settings.simulateurParams.maxAmout - self.settings.simulateurParams.scaleParamsA); 
                    self.settings.simulateurParams.scaleFactor3 = self.settings.simulateurParams.scaleFactor + ((se - self.settings.simulateurParams.scaleParamsA) * scaleFactorTMP);
                    
                    
                    val = (se / self.settings.simulateurParams.scaleFactor3 );
                    //console.log(val);
                    //self.settings.simulateurParams.scaleEndValue = se;
                    }
                }
               
                return val;
            },
            graduation: function(objID)
            {
                objID = $(objID);
                var maxI = 15;
            
                for (var i = 0 ; i <= maxI; i++)
                {
                    //   console.log(i);
                    var e = (95 / maxI) * i + 5;
                    objID.append("<span class=\"tick\" style=\"left: "+e+"%;\"><span>&#149;</span> </span>");
                }
            
            },
           
            //INIT WHITOUT CHOICE
            initSimWithoutChoice: function( ) {
                
                // productName
                //var selectionEle = $("#"+this.settings.choiceSelectID+" option:selected");
                //var selectValue = selectionEle.attr("value");
                //$(".productName").html( selectionEle.html());
                var selectValue = $('html').attr('data-product');
                this.SimType = selectValue;
                if(selectValue == 'PH'){
                        //console.log(translation.taux[la]);
                   $('#resumTauxLabel').text(translation.taux[la]);
                   $('.notVisiblePH').addClass('hide');
                }else{
                     $('#resumTauxLabel').text(translation.taeg[la]);
                     $('.notVisiblePH').removeClass('hide');
                }
                self = this;
               // console.log(ProdcutAccr);
                this.afficher(selectValue);
	
			},
            //INIT SIM CHOICE ( <SELECT> => TYPE OF CREDIT)
		initSimChoice: function( ) {
                
                // productName
                 
                var selectValue = $('html').attr('data-product');
                var selectionEle = $('#'+this.settings.choiceSelectID+' option[value="'+selectValue+'"]');
//                console.log(selectValue);
                selectionEle.attr('selected', 'selected');
                $(".productName").html( selectionEle.html());
                $('#'+this.settings.choiceSelectID).niceSelect();
                this.SimType = selectValue;
                
                if(selectValue == 'PH'){
                        //console.log(translation.taux[la]);
                   $('#resumTauxLabel').text(translation.taux[la]);
                   $('.notVisiblePH').addClass('hide');
                }else{
                     $('#resumTauxLabel').text(translation.taeg[la]);
                     $('.notVisiblePH').removeClass('hide');
                }
                //RESET TO PAT IF PH IS SELECTED (IF USER HITS BACK BUTTON AFTER BEING REDIRECT TO PH)
               /* if(selectValue == "PH"){
                     $('#'+this.settings.choiceSelectID+' option')[0].selected = true;
                     this.SimType = 'PAT';
                }*/
                
                $( "#"+this.settings.choiceSelectID).on('change', this.initSimChoiceChange);//change
                self = this;
                this.afficher(selectValue);
	
			},
            initSimChoiceChange : function(e){
                
                var selectionEle = $("#"+self.settings.choiceSelectID+" option:selected");
                var selectValue = selectionEle.attr("value");
                self.SimType = selectValue;
     //           console.log(selectValue);
                //REDIRECT IF SELECT IS PH
                /*if(selectValue == 'PH'){
                    window.location = self.settings.rootDomainUrl+'/solutions-credit/solutions-immo/pret-hypothecaire/';
                    return false;
                }*/
                
                
                 if(selectValue == 'PH'){
                        console.log(translation.taux[la]);
                   $('#resumTauxLabel').text(translation.taux[la]);
                   $('.notVisiblePH').addClass('hide');
                }else{
                     $('#resumTauxLabel').text(translation.taeg[la]);
                     $('.notVisiblePH').removeClass('hide');
                     if(selectValue == "PATCL"){
                        $('#SimM .badgeTaux').addClass('hide');
                     }else{
                        $('#SimM .badgeTaux').removeClass('hide');
                     }
                }
            
                $(".productName").html( $( selectionEle ).html() );
                $( "#sliderAmount" ).css('height', $("#sliderAmount").height() + "px").slider('destroy');
                 $("#selectMount").off('click', self.toggleInputAmount);
               $('#exampleInputAmountSubmit').off('click', self.updateInputAmount);
                $("#slider_more").off('click', self.moreLess );
                $("#slider_less").off('click', self.moreLess );

                $("#SimAsk").off('click',self.simAsk);
            
                
            
                self.afficher( selectValue );
            },
            
            afficher : function(typePret){
        
                var rootPathOfLegal = '/TauxLoan/';

                switch(typePret) {
                    ///// récupérer ceux de production 
                    case "PA":
                    $("#legal").load( rootPathOfLegal+typePret+'-'+this.settings.lang+'.txt');
                    break;
                     case "PAold":
                    $("#legal").load( rootPathOfLegal+typePret+'-'+this.settings.lang+'.txt');
                    break;
                     case "PAnew":
                    $("#legal").load( rootPathOfLegal+typePret+'-'+this.settings.lang+'.txt');
                    break;
                     case "PAnewoccase":
                    $("#legal").load( rootPathOfLegal+typePret+'-'+this.settings.lang+'.txt');
                    break;
                     case "PAoccase":
                    $("#legal").load( rootPathOfLegal+typePret+'-'+this.settings.lang+'.txt');
                    break;    
                    case "PT":
                         $("#legal").load( rootPathOfLegal+typePret+'-'+this.settings.lang+'.txt');
                    break;
                    case "PE":
                         $("#legal").load( rootPathOfLegal+typePret+'-'+this.settings.lang+'.txt');
                    break;
                    case "PH":
                         $("#legal").load( rootPathOfLegal+typePret+'-'+this.settings.lang+'.txt');
                    break;
                
                    case "REGR" :
                         $("#legal").load( rootPathOfLegal+typePret+'-'+this.settings.lang+'.txt');
                    break;
                    case "CENTRAL":
                        $("#legal").load( rootPathOfLegal+typePret+'-'+this.settings.lang+'.txt');
                        break;
                    case "REFIN":
                        $("#legal").load( rootPathOfLegal+typePret+'-'+this.settings.lang+'.txt');
                        break;
                    default: ////  case "PAT":
                         $("#legal").load( rootPathOfLegal+'PAT-'+this.settings.lang+'.txt');
                    break;
                    
                }
//                console.log('typePret', typePret);

                $.ajax({
                    url: "/TauxLoan/converteur.php?t="+typePret,//todo: ajouter le init step
                    dataType: 'json',
                    contentType: 'text/json',
                    success: function(j) {
                        //console.log("TAUX CHECKED");
                        self.settings.simulateurParams.json = j;
                        self.settings.simulateurParams.configSim= j.shift();
                        self.settings.simulateurParams.minAmout = self.settings.simulateurParams.configSim[4]?self.settings.simulateurParams.configSim[4]:j[0].min;
                        self.settings.simulateurParams.maxAmout = self.settings.simulateurParams.configSim[6]?self.settings.simulateurParams.configSim[6]:j[j.length-1].max;
                        self.settings.simulateurParams.defautValue= self.settings.simulateurParams.configSim[8];
                        self.settings.simulateurParams.stepMoney= self.settings.simulateurParams.configSim[10]?self.settings.simulateurParams.configSim[10]:1;
                        self.settings.simulateurParams.minAmout =self.settings.simulateurParams.minAmout*1;
                        self.settings.simulateurParams.maxAmout =self.settings.simulateurParams.maxAmout*1;
                        self.settings.simulateurParams.defautValue =self.settings.simulateurParams.defautValue*1;
                        self.settings.simulateurParams.stepMoney =self.settings.simulateurParams.stepMoney*1;
        
        
                        self.settings.simulateurParams.scaleParamsA = self.settings.simulateurParams.configSim[12] ? self.settings.simulateurParams.configSim[12] : 1 ;
                        self.settings.simulateurParams.scaleParamsB = self.settings.simulateurParams.configSim[13] ? self.settings.simulateurParams.configSim[13] : 1 ;
        
                        self.settings.simulateurParams.scaleFactor = self.settings.simulateurParams.scaleParamsA / self.settings.simulateurParams.scaleParamsB ;   // 50000/80000 = 0.625;
                        self.settings.simulateurParams.scaleFactor2 = (1-self.settings.simulateurParams.scaleFactor)/ ( self.settings.simulateurParams.maxAmout - self.settings.simulateurParams.scaleParamsB ) ; // = 0.01875
                        //0.00001875; //
                        
                        $('#tauxAnn').html(self.format(self.settings.simulateurParams.configSim[0])+'%'+'<span>*</span>');

                        self.initSim(self.settings.simulateurParams.defautValue);
                    },
                    error: function(msg) {
                        alert('ERROR '+msg);
                        alert(msg);
        
                    },
                    complete: function(json) {
        
        
                    }
                });

            },
            
            initSim : function(dv)
            {
                
                $("#selectMount").on('click', self.toggleInputAmount);
                //$('#exampleInputAmount').on('keyup', self.updateInputAmount);
                $('#exampleInputAmountSubmit').on('click', self.updateInputAmount);
                //$('#exampleInputAmount').on('change', self.updateInputAmount);
                $('#exampleInputAmount').attr('min', self.settings.simulateurParams.minAmout);
                $('#exampleInputAmount').attr('max', self.settings.simulateurParams.maxAmout);
                //$('#exampleInputAmount').val(self.settings.simulateurParams.minAmout);
                
        
                $( "#sliderAmount" ).slider({
                    animate: "fast",
                    value: self.settings.simulateurParams.minAmout,
                    min: self.settings.simulateurParams.minAmout  ,
                    max: self.settings.simulateurParams.maxAmout,
                    //   step: stepMoney,
                    change: function( e, ui ) {
                        if(self.settings.mensuMode == 'slybox'){
                                self.initMensualite();
                                self.slybox(e,ui,self.settings.simulateurParams.scaleEndValue); 
                        }else{
                             self.slideslide(e,ui,self.settings.simulateurParams.scaleEndValue);    
                        }
                       
                       self.targetMontant.html(  "<span class='val'>"+ self.format(self.settings.simulateurParams.scaleEndValue) +" €</span>" );
                        //$('#exampleInputAmount').val(self.settings.simulateurParams.scaleEndValue);
        
                    },
                    create: function( e, ui ) {
                        self.targetMontant  =  $(e.target).find(".ui-slider-handle");
        
                        $("#slider_more").on('click', self.moreLess );
                        $("#slider_less").on('click', self.moreLess );
        
                        $("#SimAsk").on('click',self.simAsk);
        
                        $( "#sliderAmount" ).slider("value",self.scaleFactorDynInvert(dv)).find(".ui-slider-handle").html(  "<span class='val'>"+self.format(dv)+" €</span>" ) ;
                        $( "#amount" ).html(self.format(dv)+"€" );
                        $('#sliderAmouMin').html(self.settings.simulateurParams.minAmout+'€');
                        $('#sliderAmouMax').html(self.settings.simulateurParams.maxAmout+'€');
                        self.SimMontant =  dv ;
                        self.settings.simulateurParams.scaleEndValue = dv;
                        //self.graduation("#sliderAmount #bg");
                        switch(self.settings.mensuMode){
                                        case 'slybox':
                                                self.initMensualite();
                                                self.slybox(e,ui,self.SimMontant); 
                                        break;
                                        default:
                                                self.slideslide(e,ui,self.SimMontant); 
                                        break;
                        }
                       $('#exampleInputAmount').val(dv);
        
        
        
        
                    },
                    stop: function( e, ui ) {
                        //SimMontant =  scaleEndValue ;
                        $( "#amount" ).html( self.format(self.settings.simulateurParams.scaleEndValue)+"€" );
                    },
        
                    slide: function( e, ui ) {
        
                        self.settings.simulateurParams.scaleEndValue = self.scaleFactorDyn( ui.value );
                        //self.settings.simulateurParams.scaleEndValue = ui.value;
        
                        self.SimMontant =  self.settings.simulateurParams.scaleEndValue ;
                        //self.slideslide(e,ui,self.SimMontant);
                        $( "#amount" ).html( self.format(self.settings.simulateurParams.scaleEndValue) +"€");
                        self.targetMontant.html(  "<span class='val'>"+ self.format(self.settings.simulateurParams.scaleEndValue) +" €</span>" );
                        
                    }
        
                });
        
        
        
            },
            updateInputAmount: function(e){
                e.preventDefault();
                var val = parseFloat($('#exampleInputAmount').val());
                
                if(val >= self.settings.simulateurParams.minAmout){
                       if( val <= self.settings.simulateurParams.maxAmout){
                                
                       }else{
                        val = self.settings.simulateurParams.maxAmout;
                       }
                }else{
                        val = self.settings.simulateurParams.minAmout;
                }
                
                //console.log(val);
                $('#exampleInputAmount').val(val);
                $( "#sliderAmount" ).slider("value",self.scaleFactorDynInvert(val)).find(".ui-slider-handle").html(  "<span class='val'>"+self.format(val)+" €</span>" ) ;
                 $( "#amount" ).html(self.format(val)+"€" );
                 self.SimMontant =  val;
                 self.settings.simulateurParams.scaleEndValue =val;
                 self.slybox(e,null,val);
                
            },
            toggleInputAmount: function(e){
                if($('#toggleIcon').hasClass('fa-toggle-on')){
                        $('#toggleIcon').removeClass('fa-toggle-on');
                        
                        $('#selectMount').parent().removeClass('inputAmountDisplay');
                         $("#countAmou").removeClass('hide');
                         $("#inputAmountContainer").addClass('hide');
                }else{
                        $('#toggleIcon').addClass('fa-toggle-on');
                        $("#countAmou").addClass('hide');
                        $("#inputAmountContainer").removeClass('hide');
                        $('#selectMount').parent().addClass('inputAmountDisplay'); 
                }
                
            },
    
    
            simAsk: function()
            {
                
                /*console.log("Sim TYPE : "+SimType);
                console.log("Sim Montant : "+SimMontant);
                console.log("Sim Duree : "+Simduree);
                console.log("Sim Mensualité : "+SimMensualite);
                console.log("Sim TAEG : "+SimTaeg);*/
            
                 var languagePrefixSimu = 'fr';
                 switch(self.lang){
                    case 'lb':
                        languagePrefixSimu = 'lu';
                    break;
                    case 'pt':
                        languagePrefixSimu = 'pt';
                    break;
                    case 'en':
                        languagePrefixSimu = 'en';
                    break;
                    case 'nl':
                        languagePrefixSimu = 'nl';
                        break;
                    default :
                        languagePrefixSimu = 'fr';
                    break;
                 }
               // $("body").append('<form id="ASKyy" method=POST action="' + "https://demande.cpe-credit.com/1qpp/Simulation/" + languagePrefix + "" + '"><input type=hidden name=data[Request][type] value="' + SimType + '" /><input type=hidden name=data[Request][montant] value="' + SimMontant + '" /><input type=hidden name=data[Request][duree] value="' + Simduree + '" /><input type=hidden name=data[Request][taeg] value="' + SimTaeg + '" /><input type=hidden name=data[Request][mensualite] value="' + SimMensualite + '" /></form>'), $("#ASKyy").submit();
            
            
  $("#ASKyy").append ( '<input type=hidden name=data[Request][type] value="'
                + self.SimType + '" /><input type=hidden name=data[Request][montant] value="'
                + self.SimMontant + '" /><input type=hidden name=data[Request][duree] value="'
                + self.Simduree + '" /><input type=hidden name=data[Request][taeg] value="'
                + self.SimTaeg + '" /><input type=hidden name=data[Request][mensualite] value="'
                + self.SimMensualite + '" />');
                //   $("#ASKyy").submit();

                },
            
            
            slideslide: function (e,ui,v){

                    //        $('#propal').html('<button id="times_more" type="button" class="glyphicon glyphicon-plus"></button> <button id="times_less" type="button" class="glyphicon glyphicon-minus"></button> <div class="col-md-12 clear"><div id="ui-slider-times" class="row"><div id="sliderTimes"><div id="bg"></div></div></div></div>');
                if( typeof( $('#sliderTimes').slider("instance") ) == "undefined")
                {
                    $('#propal').addClass("Timder col-md-12 clear").html('<button id="times_more" type="button" class="glyphicon glyphicon-plus"></button> <button id="times_less" type="button" class="glyphicon glyphicon-minus"></button>  <div id="ui-slider-times" class="row"><div id="sliderTimes" class="ui-slider ui-corner-all ui-slider-horizontal ui-widget ui-widget-content"><div id="bg"></div> <span class="ui-slider-handle ui-state-default ui-corner-all"><span class="val">  </span></span></div></div>');
                }
                
                
                    self.t = self.JKP = [];
                
                    for (var k in self.settings.simulateurParams.json ){
                
                        if( self.settings.simulateurParams.json[k].max >= v && self.settings.simulateurParams.json[k].min <= v )
                        {
                            self.inittimes = self.settings.simulateurParams.json[k];
                            for (var p in self.inittimes) {
                                if ( self.inittimes[p] != "" && p!=="min"&&p!=="max"&&p!="id"  )
                                {
                                    self.t.push( p*1 );
                                    self.JKP.push(self.inittimes[p]*1);
                                }
                            }
                            break;
                        }
                    }
                    
                    //console.table(self.settings.simulateurParams.json);
                    //console.table(JKP);
                
                
                
                    if(e.type == "slide" && typeof( $('#sliderTimes').slider("instance") ) !== "undefined"  )
                    {
                        self.Simduree = self.t[ self.JKP.length-2] *1;
                        self.insertValueFromSlide( self.JKP[ self.JKP.length-2] );
                        
                        self.targetDisplayMonth.html(   "<span class='val'>"+  self.JKP[ self.JKP.length-2] + " "+monthTranslate[la]+"</span>"  );
                       $('#sliderTimes').slider( {
                           value : self.JKP[ self.JKP.length-2],
                           max : self.JKP[ self.JKP.length-2]
                       } );
                      
                
                    }
                    else
                    {
                        if ( $('#sliderTimes').slider() ){
                            $('#sliderTimes').slider( "destroy" );
                            $("#times_more").off('click', self.moreLessTime );
                            $("#times_less").off('click', self.moreLessTime );
                        }
                 //console.log(self.JKP);
                    $('#sliderTimes').slider({
                       
                        min: self.JKP[0] ,
                        max : self.JKP[ self.JKP.length-2],
                        value : self.JKP[ self.JKP.length-2],
                        change: function(e, ui) {
                            self.targetDisplayMonth.html( "<span class='val'>"+ ui.value +" "+translation.month[la]+"</span>" );
                            self.Simduree = ui.value;
                            self.SimMensualite = self.mensualite( self.SimMontant, self.Simduree, self.SimTaeg) ;
                        },
                        create: function (e,ui)
                        {
                            $("#times_more").on('click', self.moreLessTime );
                            $("#times_less").on('click', self.moreLessTime );
                            self.Simduree = self.JKP[ self.JKP.length-2] *1;
                            var v = ui.value*1;
                            self.targetDisplayMonth =  $(e.target).find(".ui-slider-handle ");
                            $('#sliderTimes').slider("value", self.JKP[ self.JKP.length-2] );
                            self.targetDisplayMonth.html(   "<span class='val'>"+  self.JKP[ self.JKP.length-2] +" "+translation.month[la]+"</span>"  );
                
                            self.insertValueFromSlide(ui);
                
                
                            self.graduation("#sliderTimes #bg");
                
                
                
                        },
                        slide: function (e,ui)
                        {
                            
                            self.insertValueFromSlide(ui);
                            self.targetDisplayMonth.html(   "<span class='val'>"+  ui.value +" "+translation.month[la]+"</span>"  );
                        }
                
                    }); /**/
                    }
                
            },
            initMensualite: function()
                {
                    
                      self.$frame  = $('#propal');
                       self.$selectableUI = $('#propal .ui-selectable') ;
                       self.listMensu = [] ;
                    //   console.log( $selectableUI ) ; 
                       
                    /*if ( self.isMobile )
                    {
                
                    var posStartAt = 0;  
                            
                           
                        if ( self.hadSelected &&  document.getElementById(self.hadSelected) ) 
                        {
                            posStartAt = (self.listMensu.indexOf(self.hadSelected)>=0)?self.listMensu.length-self.listMensu.indexOf(self.hadSelected)-1: 0 ;
                        }else
                        {
                            posStartAt = 0; 
                        }
                          
                
                         }*/
                          
                        //var positionY ;
                        
                       
                },
            slybox: function (e,ui,v){

                        //if ( sly ) { sly.destroy(); }
                        self.listMensu = [];
                        $('#propalSeeMoreBtn').off('click', self.showMorePropal);
                        $("#propal").html('<div id="firstPack"></div><div id="propalMoreContainer"><div id="propalSeeMoreBtn" class="hide"><span>'+translation.voirPlus[la]+'<i class="fa fa-angle-double-right"></i></span></div><div id="propalMore" class="hide"></div></div>');
                
                        $("#AmountBorrowed").text( self.format(v) );
                        self.t = self.JKP = [];
                
                         
                        for (var k in self.settings.simulateurParams.json ){
                
                        if( self.settings.simulateurParams.json[k].max >= v && self.settings.simulateurParams.json[k].min <= v )
                        {
                            
                               
                            self.inittimes = self.settings.simulateurParams.json[k];
                            var propalNumber = self.getPropalNumber(self.inittimes);
                            //console.log(propalNumber);
                            var propalCount = 0;
                            if(propalNumber > 6){
                                $('#propalSeeMoreBtn').removeClass('hide');
                                $('#propalSeeMoreBtn').on('click', self.showMorePropal);
                            }
                            var propalContainerID = "#propalMore";
                            for (var p in self.inittimes) {
                                
                                
                               self.isSelection = "";
                                if ( self.inittimes[p] != "" && p!=="min"&&p!=="max"&&p!="id"  )
                                {
                                    if(propalCount >= (propalNumber - 6)){
                                        propalContainerID = "#firstPack";
                                        
                                    }
                                    propalCount ++;    
                                    self.listMensu.push("m"+p);
                                    if(self.SimType == 'PH'){
                                        $(propalContainerID).prepend(" <div id='m"+p+"' data-month='"+p+"' data-taeg='"+self.inittimes[p]
                                        +"' data-mensu='"+self.mensualite(v,p, self.inittimes[p])
                                        + "' class='ui-selectable'> "
                                        +"<ul><li><b>"   + self.format (self.mensualite(v,p, self.inittimes[p] ) )+"<small> \u20AC</small></b></li> "
                                        +"<li>"  + p/12 + translation.year[la]+" </li> "
                                        + " </ul> </div>");
                                    }else{
                                        $(propalContainerID).prepend(" <div id='m"+p+"' data-month='"+p+"' data-taeg='"+self.inittimes[p]
                                        +"' data-mensu='"+self.mensualite(v,p, self.inittimes[p])
                                        + "' class='ui-selectable'> "
                                        +"<ul><li><b>"   + self.format (self.mensualite(v,p, self.inittimes[p] ) )+"<small> \u20AC</small></b></li> "
                                        +"<li>"  + p + translation.month[la]+" </li> "
                                        + " </ul> </div>");
                                    }
                                    
                                    self.t.push( p*1 );
                                    self.JKP.push(self.inittimes[p]*1);
                                }
                
                            }
                            /* slyyyy  */
                            if( self.settings.isMobile)
                            {
                            var widthPropal = ($("#propal").children().length) * ($("#Sim .ui-selectable").width() + 5) ;  
                            //$("#propal").css("width", widthPropal+"px");     
                                
                            }
                            break;
                        }
                        
                
                    }
                
                       
                     $("#firstPack .ui-selectable:first-child").addClass("selected");
                
                                
                       /* if ( self.hadSelected &&  document.getElementById(self.hadSelected) ) 
                            {
                                $("#"+self.hadSelected).addClass("selected" );
                            }else
                            {
                              $('.ui-selectable:first-child').addClass("selected");
                               
                            }*/
                            
                        $("#propal .ui-selectable").on("click", function(e,ui) {
                                //console.log(e.currentTarget);
                                $('#propal .ui-selectable').removeClass("selected"); 
                                $( e.currentTarget).addClass("selected"); 
                                self.insertValueFromSlybox( $(e.currentTarget).data());
                        });
                            $("#propal .selected").trigger("click"); 
                
            },
            
            getPropalNumber: function(data){
                
                if(window.innerWidth > 767){
                  return 6;
                }
                var count = 0;
                for (var p in data ){
                        if ( self.inittimes[p] != "" && p!=="min"&&p!=="max"&&p!="id"  ){
                                count ++;                                        
                        }
                }
                
                return count;
                
                
            },
            
            showMorePropal:function(e){
                $('#propalSeeMoreBtn').addClass('hide');
                $('#propalMore').removeClass('hide');
                 $('#propalSeeMoreBtn').off('click', self.showMorePropal);
                 
            },
            insertValueFromSlybox:function (ee)
                {
                        var data = ee ; 
                        self.Simduree=  data.month ; 
                        self.SimTaeg=  data.taeg ; 
                        self.SimMensualite=  data.mensu; 
                        self.hadSelected = "m"+ self.Simduree;
            
                        $("#mensu").html(  self.format(self.SimMensualite) + "\u20AC");
                        if(self.SimType == 'PH'){
                                 $("#time").html(  self.Simduree/12 + translation.year[la]);
                        }else{
                                $("#time").html(  self.Simduree + translation.month[la]);
                        }
                        
                        
                        $("#JKP").html(  self.SimTaeg + "%*");
                        self.allCost = self.SimMensualite *  self.Simduree ;
                        $("#allCost").html( self.format(self.allCost)  + "\u20AC");
                },
            
            insertValueFromSlide: function(ui)
            {
                var uivaluetester = ui.value == undefined ?  self.JKP[ self.JKP.length-2] : ui.value;
            
                for ( var k in self.inittimes )
                {
                    
                    if ( k%2 == 0 && uivaluetester <= k )
                    {
                        
                        self.SimTaeg = self.inittimes[k];
                        //console.log(self.SimTaeg);
                        break ;
                    }
                }
            
                self.Simduree = uivaluetester ;
                self.SimMensualite = self.mensualite( self.SimMontant, uivaluetester, self.SimTaeg) ;
                self.allCost = self.SimMensualite *  self.Simduree;
            
                $("#mensu").html( self.format(self.SimMensualite) + " €");
                $("#time").html(  self.Simduree + " "+translation.month[la]);
                //console.log(self.SimTaeg);
                $("#JKP").html(  self.SimTaeg + " %");
                $("#allCost").html( self.format(self.allCost)  + " €");
            },
            
            moreLess: function(e)
            {
                var sss,ttt;
            
                if(e.currentTarget.id == "slider_more"){sss = self.settings.simulateurParams.stepMoney}else{sss = -self.settings.simulateurParams.stepMoney};
                
                var nextAmount = self.settings.simulateurParams.scaleEndValue + sss;
        //        console.log(self.settings.simulateurParams.scaleEndValue);
                if(nextAmount > self.settings.simulateurParams.maxAmout){
                    //nextAmount = maxAmout
                    return;
                }
                
                if(nextAmount < self.settings.simulateurParams.minAmout){
                    //console.log("locked");
                    //nextAmount = minAmout;
                    //console.log('minAmout '+minAmout);
                    //console.log('AFTER '+scaleEndValue);
                    return;
                }
               
                var nextValue = self.scaleFactorDynInvert(nextAmount);
                
         //        console.log(nextValue);
               
                self.settings.simulateurParams.scaleEndValue = nextAmount;
                
                $( "#sliderAmount" ).slider( "value" ,  nextValue ) ;
                
                //console.log($( "#sliderAmount" ).slider( "value"));
                $( "#amount" ).html(  self.format( nextAmount  )+"€" );
                 $('#exampleInputAmount').val(nextAmount);
                self.SimMensualite = self.mensualite( nextAmount, self.Simduree, self.SimTaeg) ;
                self.allCost = self.SimMensualite *  self.Simduree;
                self.SimMontant = nextAmount;
                $("#mensu").html( self.format(self.SimMensualite) + " €");
                $("#allCost").html( self.format(self.allCost)  + " €");
                
                $( "#sliderAmount span span.val" ).html(  self.format( nextAmount  ) +" €"   );
            
                $( "#sliderAmount" ).slider().trigger("stop");
            },
            
            
            moreLessTime: function(e)
            {
            
                var eee;
                var obj = $('#sliderTimes');
            
                if(e.currentTarget.id == "times_more"){eee = 1}else{eee = -1};
                
            /*       console.log("Sim TYPE : "+SimType);
            console.log("Sim Montant : "+SimMontant);
            console.log("Sim Duree : "+Simduree);
            console.log("Sim Mensualité : "+SimMensualite);
            console.log("Sim TAEG : "+SimTaeg);
              */  
                
                
                var vall = obj.slider("value")+eee;
                
                if(vall > self.JKP[ self.JKP.length-2]){
                    return;
                }
                
                if (vall < self.JKP[0]){
                    return;
                }
                
               
            
                obj.slider( "value" , vall ) ;
                $( "#time" ).html(   vall + " mois"  );
                $( "#sliderTimes span span.val" ).html(  vall + translation.month[la]   );
                obj.slider().trigger("change");
            
            }
            
            
            
            
        });
            
		

		// A really lightweight plugin wrapper around the constructor,
		// preventing against multiple instantiations
		$.fn[ pluginName ] = function( options ) {
			return this.each( function() {
				if ( !$.data( this, "plugin_" + pluginName ) ) {
					$.data( this, "plugin_" +
						pluginName, new dpiSim( this, options ) );
				}
			} );
		};

} )( jQuery, window, document );