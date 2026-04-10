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
		var pluginName = "dpiSimPH",
			defaults = {
                sliderAmountPHmin : 50000,
                sliderAmountPHmax : 1000000,
                sliderAmountPHinitVal : 50000,
                sliderAmountPHstep : 5000,
                sliderAmountPHRangeAmount : 950000,

                sliderAmountPHPercentRatio : 0.526315, // 100/(sliderAmountPHRangeAmount/sliderAmountPHstep);

                sliderAmountPHScaledVal : 50000, // = > sliderAmountPHinitVal;

                //APPORT
                isApport : false,
                sliderApportPHmin : 0,
                sliderApportPHmax : 1000000,
                sliderApportPHinitVal : 0,
                sliderApportPHstep : 1000,
                sliderApportPHRangeApport : 1000000, // sliderApportPHmax - sliderApportPHmin;
                sliderApportPHPercentRatio : 0.1, // 100/(sliderApportPHRangeApport/sliderApportPHstep);
                sliderApportPHScaledVal : 0,

                //NOTAIRE
                isNotaire : false,
                fraisNotairePercent : 0.165, //POURCENTAGE DES FRAIS DE NOTAIRE
            
                //PH DATA
                rootDomain:"beta.cpe.finday.be",
                funnelDomain:"betacpe.2ds.be"
                            };
               var self;
                

		// The actual plugin constructor
		function dpiSimPH ( element, options ) {
			this.element = element;

			// jQuery has an extend method which merges the contents of two or
			// more objects, storing the result in the first object. The first object
			// is generally empty as we don't want to alter the default options for
			// future instances of the plugin
			this.settings = $.extend( {}, defaults, options );
			this._defaults = defaults;
			this._name = pluginName;
            
            //HACK TAB BOOTSTRAP    
            this.wWidth = window.innerWidth;
            if(this.wWidth > 767){
        
                $('#offers .tab-pane').addClass('active');
        
            }
            $(window).resize(function(){
                this.wWidth = window.innerWidth;
                 if(this.wWidth > 767){
        
                    $('#offers .tab-pane').addClass('active');
        
                 }else{
        
                    $('#offers .tab-pane').removeClass('active');
        
                    $('#p30').addClass('active');
        
                 }
            });
            //INIT
            this.lang = $('html').attr('lang');
            this.langPrefix = this.lang.substr(0, 2);
            this.langPrefix = this.langPrefix.replace('lb', 'lu');
            this.langPrefixUrl = this.langPrefix;
            if(this.langPrefixUrl == 'fr'){
                this.langPrefixUrl = '';
                if(this.settings.rootDomain == 'cpe-credit.com'){
                    this.langPrefixUrl = 'www.';
                }
            }else{
                this.langPrefixUrl += ".";
            }
            
            this.rootDomainUrl = 'https://'+this.langPrefixUrl+this.settings.rootDomain;
            this.funnelDomainUrl = 'https://'+this.settings.funnelDomain;
            
            this.jsonUrl = this.rootDomainUrl +'/wp-content/themes/DStrap/simPH2.json';
        
            this.jsonData = JSON.parse('[]');
        
            this.montantTotal = this.settings.sliderAmountPHinitVal;
        
            //MODAL CONFIG
        
            this.productsName = {
                'fr' :{
                'Produit-Fixe': 'Taux fixe*' ,
        
                'Produit-Variable-1/1/1': 'Taux variables* (1/1/1)' ,
        
                'Produit-Variable-5/5/5': 'Taux variables* (5/5/5)',
        
                'Produit-Variable-10/5/5': 'Taux variables* (10/5/5)',
        
                'Produit-Accordeon-15-18':'Accordéon* 15-18',
                'Produit-Accordeon-20-25':'Accordéon* 20-25',
        
                'Produit-Accordeon-25-30': 'Accordéon* 25-30',
                'accordéon': 'Accordéon'
                },
                'en':{
                'Produit-Fixe': 'Fixed rates*' ,
        
                'Produit-Variable-1/1/1': 'variable rates* (1/1/1)' ,
        
                'Produit-Variable-5/5/5': 'variable rates* (5/5/5)',
        
                'Produit-Variable-10/5/5': 'variable rates* (10/5/5)',
        
                'Produit-Accordeon-15-18':'Accordion* 15-18',
                'Produit-Accordeon-20-25':'Accordion* 20-25',
        
                'Produit-Accordeon-25-30': 'Accordion* 25-30',
                'accordéon': 'Accordion'
                },
                'lu':{
                'Produit-Fixe': 'Festen Taux*' ,
        
                'Produit-Variable-1/1/1': 'Variabel Zënsen* (1/1/1)' ,
        
                'Produit-Variable-5/5/5': 'Variabel Zënsen* (5/5/5)',
        
                'Produit-Variable-10/5/5': 'Variabel Zënsen* (10/5/5)',
        
                'Produit-Accordeon-15-18':'Kräiz* 15-18',
                'Produit-Accordeon-20-25':'Kräiz* 20-25',
        
                'Produit-Accordeon-25-30': 'Kräiz* 25-30',
                'accordéon': 'Kräiz'
                },
                'pt':{
                'Produit-Fixe': 'Taxa fixa*' ,
        
                'Produit-Variable-1/1/1': 'Taxas variáveis* (1/1/1)' ,
        
                'Produit-Variable-5/5/5': 'Taxas variáveis* (5/5/5)',
        
                'Produit-Variable-10/5/5': 'Taxas variáveis* (10/5/5)',
        
                'Produit-Accordeon-15-18':'Acordeão* 15-18',
                'Produit-Accordeon-20-25':'Acordeão* 20-25',
        
                'Produit-Accordeon-25-30': 'Acordeão* 25-30',
                'accordéon': 'Acordeão'
                }
            };
        
            
        
            this.infobullePopupInfo = {
                'fr':{
                'Produit-Fixe': '*<em>Taux d\'intérêt fixe pendant toute la durée</em>' ,
        
                'Produit-Variable-1/1/1': '*<em>Taux d\'intérêt adapté tous les ans</em>' ,
        
                'Produit-Variable-5/5/5': '*<em>Taux d\'intérêt adapté tous les 5 ans</em>',
        
                'Produit-Variable-10/5/5': '*<em>Taux d\'intérêt adapté une première fois après 10 ans et ensuite tous les 5 ans</em>',
        
                'Produit-Accordeon-15-18':'*<em>La durée peut fluctuer en fonction des taux avec une durée maximale de 18 ans</em>',
                'Produit-Accordeon-20-25':'*<em>La durée peut fluctuer en fonction des taux avec une durée maximale de 25 ans</em>',
        
                'Produit-Accordeon-25-30': '*<em>La durée peut fluctuer en fonction des taux avec une durée maximale de 30 ans</em>'
                },
                'en':{
                'Produit-Fixe': '*<em>Fixed interest rate throughout the term</em>' ,
        
                'Produit-Variable-1/1/1': '*<em>Interest rate adjusted every year</em>' ,
        
                'Produit-Variable-5/5/5': '*<em>Interest rate adjusted every 5 years</em>',
        
                'Produit-Variable-10/5/5': '*<em>Interest rate adjusted for the first time after 10 years and then every 5 years</em>',
        
                'Produit-Accordeon-15-18':'*<em>The duration may fluctuate according to the rates with a maximum duration of 18 years</em>',
                'Produit-Accordeon-20-25':'*<em>The duration may fluctuate according to the rates with a maximum duration of 25 years</em>',
        
                'Produit-Accordeon-25-30': '*<em>The duration may fluctuate according to the rates with a maximum duration of 30 years</em>'
                },
                'lu':{
                'Produit-Fixe': '*<em>Fixed Zinssatz während de Begrëff</em>' ,
        
                'Produit-Variable-1/1/1': '*<em>D\'Zënssaz gëtt all Joer ugepasst</em>' ,
        
                'Produit-Variable-5/5/5': '*<em>Zënter all Joer 5 Joer</em>',
        
                'Produit-Variable-10/5/5': '*<em>D\'Zënssätz huet no der éischter Kéier no 10 Joer an all 5 Joer ugepasst</em>',
        
                'Produit-Accordeon-15-18':'*<em>D\'Dauer kann schwankt mat den Zënsen mat enger maximaler Dauer vun 18 Joer</em>',
                'Produit-Accordeon-20-25':'*<em>D\'Dauer kann schwankt mat den Zënsen mat enger maximaler Dauer vun 25 Joer</em>',
        
                'Produit-Accordeon-25-30': '*<em>D\'Dauer kann schwankt mat den Zënsen mat enger maximaler Dauer vun 30 Joer</em>'
                },
                'pt':{
                'Produit-Fixe': '*<em>Taxa de juros fixa ao longo do prazo</em>' ,
        
                'Produit-Variable-1/1/1': '*<em>Taxa de juros ajustada a cada ano</em>' ,
        
                'Produit-Variable-5/5/5': '*<em>Taxa de juros ajustada a cada 5 anos</em>',
        
                'Produit-Variable-10/5/5': '*<em>Taxa de juros ajustada pela primeira vez após 10 anos e depois a cada 5 anos</em>',
        
                'Produit-Accordeon-15-18':'*<em>A duração pode flutuar de acordo com as taxas com uma duração máxima de 18 anos</em>',
                'Produit-Accordeon-20-25':'*<em>A duração pode flutuar de acordo com as taxas com uma duração máxima de 25 anos</em>',
        
                'Produit-Accordeon-25-30': '*<em>A duração pode flutuar de acordo com as taxas com uma duração máxima de 30 anos</em>'
                }
            };
            this.trads = {
                "Mensualite":{ 'fr':'Mensualite', 'en': 'Monthly', 'lu': 'Mount', 'pt':'Mensal'},
                "Taux":{'fr':'Taux', 'en': 'Rate', 'lu': 'Taux', 'pt':'Taxa'},
                "CTA":{'fr': 'voir le détail', 'en':'see the detail', 'lu':'d \'Detail kucken', 'pt': 'veja o detalhe'},
                "Oui":{'fr':'Oui', 'en':'Yes', 'lu':'jo','pt':'sim'},
                "Non":{'fr':'Non', 'en':'No', 'lu':'net','pt':'não'},
                "ans":{'fr':'ans', 'en':'years', 'lu':'Joer','pt':'anos'}
            };
            
             this.rootPathOfLegalModal = this.rootDomainUrl+'/TauxLoan/';
            
            
            //ASSIGN SELF REFERENCE
            self = this;
			this.init();
		}

		// Avoid Plugin.prototype conflicts
		$.extend( dpiSimPH.prototype, {
			init: function() {

                 //INIT MODAL LEGAL
                 $('#modalLegal').load( self.rootPathOfLegalModal+'PH-'+self.lang+'.txt');
                 //ACTIVATE TOOLTIP
                 $('[data-toggle="tooltip"]').tooltip();
                 
                 //BIND CLICK POUR APPORT RADIO
                $('.apportRadioBtn').on('click', self.toggleApport);
                
                
            
                //initAPPORT & NOTAIRE
                self.isApport = $('#apportRadio1').prop('checked');
                self.isNotaire = $('#notaireRadio1').prop('checked');
                
                if(self.isApport){
                    $('#apportAmou').removeClass('hide');
            
                    $('#otherAmountApport').removeClass('hide');
                }
                
                 //BIND CLICK POUR NOTAIRE RADIO
                 $('.notaireRadioBtn').on('click', self.toggleNotaire);
                 
                 
                  //BIND CLICK FOR AUTRE MONTANT
                 $('.selectAmountLink').on("click", self.PHselectMount);
                 
                  //BIND CLICK TO SEND VALUE
                $('#selectPHInsert').on('click', self.PHselectInsert);
                
                //BIND CLICK TO SEND VALUE
                $('#selectPHApportInsert').on('click', self.PHselectApportInsert);
                
                
                //SLIDER PH AMOUNT
                $( "#sliderPHAmount" ).slider({
                        animate: "fast",
                        value: self.settings.sliderAmountPHmin,
                        min: self.settings.sliderAmountPHmin,
                        max: self.settings.sliderAmountPHmax,
                        step: self.settings.sliderAmountPHstep,
                        change: function( e, ui ) {
                            //slideslide(e,ui,scaleEndValue);
                            self.sliderAmountPHScaledVal = ui.value;
                            if(self.sliderAmountPHScaledVal < self.sliderApportPHScaledVal){
                                self.sliderApportPHScaledVal = self.sliderAmountPHScaledVal;
                                $( "#apportAmount" ).slider( "value", self.sliderAmountPHScaledVal);
                                 $( "#apportAmount" ).find(".ui-slider-handle").html(  "<span class='val'>"+self.format(self.sliderAmountPHScaledVal)+" €</span>" ) ;
                            }
                            self.makeOffers();
                        },
                        create: function( e, ui ) {
                            //targetMontant  =  $(e.target).find(".ui-slider-handle");
                            $("#sliderPH_more").click(self.moreLessPH);
                            $("#sliderPH_less").click(self.moreLessPH);
                            //$("#SimAsk").click(simAsk);
                            $( "#sliderPHAmount" ).slider("value",self.settings.sliderAmountPHmin).find(".ui-slider-handle").html(  "<span class='val'>"+self.format(self.settings.sliderAmountPHmin)+" €</span>" ) ;
                            self.sliderAmountPHScaledVal =  self.settings.sliderAmountPHmin ;
                            self.graduation("#sliderPHAmount #bg1");
                            //slideslide(e,ui,SimMontant);
                        },
                        stop: function( e, ui ) {
                            self.sliderAmountPHScaledVal =  ui.value ;
                        },
                        slide: function( e, ui ) {
                            self.sliderAmountPHScaledVal = ui.value;
                            $( "#sliderPHAmount" ).find(".ui-slider-handle").html(  "<span class='val'>"+self.format(self.sliderAmountPHScaledVal)+" €</span>" ) ;
                            $( "#apportAmount" ).slider( "option", "max", self.sliderAmountPHScaledVal );
    
                        }
            
                    });
                
                
                 //SLIDER PH APPORT
                $( "#apportAmount" ).slider({
                        animate: "fast",
                        value: self.settings.sliderApportPHmin,
                        min: self.settings.sliderApportPHmin,
                        max: self.sliderAmountPHScaledVal,
                        step: self.settings.sliderApportPHstep,
                        change: function( e, ui ) {
                            //slideslide(e,ui,scaleEndValue);
                            self.sliderApportPHScaledVal = ui.value;
                            self.makeOffers();
                        },
            
                        create: function( e, ui ) {
                            //targetMontant  =  $(e.target).find(".ui-slider-handle");
                            $("#apport_more").click(self.moreLessPHapport);
                            $("#apport_less").click(self.moreLessPHapport);
            
                            $( "#apportAmount" ).slider("value",self.settings.sliderApportPHmin).find(".ui-slider-handle").html(  "<span class='val'>"+self.format(self.settings.sliderApportPHmin)+" €</span>" ) ;
                            self.sliderApportPHScaledVal =  self.settings.sliderApportPHmin ;
                            self.graduation("#apportAmount #bg2");
                            //slideslide(e,ui,SimMontant);
            
                        },
            
                        stop: function( e, ui ) {
                            self.sliderApportPHScaledVal =  ui.value ;
                            self.makeOffers();
                            //$( "#amount" ).html( format(scaleEndValue) );
                        },
            
                        slide: function( e, ui ) {
                            //console.log('trigger ?');
                            self.sliderApportPHScaledVal = ui.value;
                            $( "#apportAmount" ).find(".ui-slider-handle").html(  "<span class='val'>"+self.format(self.sliderApportPHScaledVal)+" €</span>" ) ;

                        }
            
            
            
                    });
                
                     $.ajax({url:self.jsonUrl, dataType:'json'}).done(function(data){
                        self.jsonData = data;
                        self.makeOffers();
                
                    });
                     
                     //MODAL HANDLING
                    $('#phProductModal').on('show.bs.modal', function (event) {
                      var button = $(event.relatedTarget); // Button that triggered the modal
                      $('#phType').text(self.productsName[self.langPrefix][button.data('product')]);
                      $('#phMontant').text(self.format(button.data('montant'))+'€');
                      $('#inputphMontant').val(button.data('montant'));
                      $('#phApport').text(self.format(button.data('apport'))+'€');
                      $('#phDuration').text(button.data('duration')+' '+self.trads['ans'][self.langPrefix]);
                       $('#inputphDuration').val(button.data('duration')*12);
                      $('#phMensualite').text(self.format(button.data('mensualite'))+'€');
                       $('#inputphMensualite').val(button.data('mensualite'));
                        var clipNotaireComment = "non";
                      if(self.isNotaire){
                        clipNotaireComment = "oui";
                        $('#phNotaire').text(self.trads['Oui'][self.langPrefix]);
                      }else{
                        $('#phNotaire').text(self.trads['Non'][self.langPrefix]);
                      }
                
                      $('#phTaux').text(self.format(button.data('taux'))+'%**');
                      $('#inputphTaux').val(button.data('taux'));
                      $('#infoBulleData').html(self.infobullePopupInfo[self.langPrefix][button.data('product')]);
                      $('#inputphComments').val('PH TYPE: '+self.productsName[button.data('product')]+ ' APPORT: '+self.format(button.data('apport'))+'€ FRAIS DE NOTAIRE INCLUS: '+clipNotaireComment);
                
                    });

			},
			
            format : function(valeur) {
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
            mensualite : function(mnt,dur,taeg){
                var mens;
                var dur12=dur/12;
                var t100=taeg/100;
                var t101=1+t100;
                var d12=1/12;
                var buf1=Math.pow(t101,d12);
                var buf2=Math.pow( 1/t101,dur12 );
                var mens=(mnt*(buf1-1))/(1-buf2),ag=(mens*dur)-mnt;
                var tauxc=(ag*100)/(mnt*dur);
                return Math.floor(mens*100)/100;
            },
    
            graduation: function(objID){
                objID = $(objID);
                var maxI = 15;
            
                for (var i = 0 ; i <= maxI; i++)
                {
                    //   console.log(i);
                    var e = (95 / maxI) * i + 5;
                    objID.append("<span class=\"tick\" style=\"left: "+e+"%;\"><span>&#149;</span> </span>");
                }
        
            },
            toggleApport: function(e){

                var bool = $(e.target).attr('value');
                if(bool == 'true'){
                    $('#apportAmou').removeClass('hide');
                    $('#otherAmountApport').removeClass('hide');
        
                    self.isApport = true;
                    self.makeOffers();
        
                }else{
        
                     $('#apportAmou').addClass('hide');
                     $('#otherAmountApport').addClass('hide');
                     self.isApport = false;
                    self.makeOffers();
        
                }

            },
            toggleNotaire: function(e){
                var bool = $(e.target).attr('value');
               if(bool == 'true'){
                   self.isNotaire = true;
                   self.makeOffers();
               }else{
                   self.isNotaire = false;
                   self.makeOffers();
               }
           },
           PHselectMount: function(e){
                $(this).addClass('hide');
                $(this).next().removeClass('hide');
            },
            PHselectInsert: function(e){
                e.preventDefault();
                var inputVal = $(this).prev().val();
                var res = 0;
                if(inputVal == undefined || inputVal == '' || inputVal.length < 1){
                    return;
                }
                var newMontant = inputVal.match(/([0-9]{1,7})/g);
                if(newMontant !== null){ 
                    if(newMontant.length > 0){
                        res = newMontant[0];
                    }
                }
        
                if(res < self.settings.sliderAmountPHmin){
                    res = self.settings.sliderAmountPHmin;
                }
        
                if(res > self.settings.sliderAmountPHmax){
                    res = self.settings.sliderAmountPHmax;
                }
        
                self.sliderAmountPHScaledVal = res;
                $(this).prev().val(res);
               // makeOffers();
                $("#sliderPHAmount").slider("value", self.sliderAmountPHScaledVal);
                $("#sliderPHAmount span span.val").html(self.format(self.sliderAmountPHScaledVal) +" €");
                $( "#apportAmount" ).slider( "option", "max", self.sliderAmountPHScaledVal );
                $( "#sliderPHAmount" ).slider().trigger("stop");

            },
            
           
            PHselectApportInsert: function(e){
    
                e.preventDefault();
                var inputVal = $(this).prev().val();
                 var res = 0;
                var sliderMax =  $( "#apportAmount" ).slider( "option", "max");
    
                if(inputVal == undefined || inputVal == '' || inputVal.length < 1){
                    return;
                }
    
                var newMontant = inputVal.match(/([0-9]{1,7})/g);
        
                if(newMontant !== null){ 
                    if(newMontant.length > 0){
                        res = newMontant[0];
                    }
                }
        
                if(res < self.settings.sliderApportPHmin){
                    res = self.settings.sliderApportPHmin;
                }
        
                if(res > sliderMax){
                    res = sliderMax;
                }
                self.sliderApportPHScaledVal = res;
        
                $(this).prev().val(res);
        
                $("#apportAmount").slider("value", self.sliderApportPHScaledVal);
        
                $("#apportAmount span span.val").html(self.format(self.sliderApportPHScaledVal) +" €");
        
                $( "#apportAmount" ).slider().trigger("stop");
        
    
            },
            moreLessPH: function(e){
                var incrementation = self.settings.sliderAmountPHstep;
                if(e.currentTarget.id == "sliderPH_less"){
                    incrementation = -incrementation;
                }
        
                var newVal = self.sliderAmountPHScaledVal+incrementation;
                if(newVal>self.settings.sliderAmountPHmax){
                    return;
                }
        
                if(newVal<self.settings.sliderAmountPHmin){
                    return;
                }
        
                self.sliderAmountPHScaledVal = newVal;
        
                //makeOffers();
                $("#sliderPHAmount").slider("value", self.sliderAmountPHScaledVal);
                $("#sliderPHAmount span span.val").html(self.format(self.sliderAmountPHScaledVal) +" €");
                $( "#apportAmount" ).slider( "option", "max", self.sliderAmountPHScaledVal );
                $( "#sliderPHAmount" ).slider().trigger("stop");
        
            },
        
            
        
            moreLessPHapport: function(e){
                var incrementation = self.settings.sliderApportPHstep;
                if(e.currentTarget.id == "apport_less"){
                    incrementation = -incrementation;
                }
                var newVal = self.sliderApportPHScaledVal+incrementation;
                if(newVal>self.settings.sliderApportPHmax){
                    return;
                }
        
                if(newVal<self.settings.sliderApportPHmin){
                    return;
                }
        
                self.sliderApportPHScaledVal = newVal;
               // makeOffers();
                $("#apportAmount").slider("value", self.sliderApportPHScaledVal);
                $("#apportAmount span span.val").html(self.format(self.sliderApportPHScaledVal) +" €");
                $( "#apportAmount" ).slider().trigger("stop");
        
            },
           makeOffers: function(){
                //INITIALISE MONTANT & FOND PROPRE
                var montant = self.sliderAmountPHScaledVal;
                var fondPropre = (self.isApport) ? self.sliderApportPHScaledVal :0 ;
                //console.log("montant : "+montant+" fondPropre : "+fondPropre );
                //SI ASSEZ DE DONNES ENTRER POUR FAIRE DES PROPOSITIONS
                if(self.isItOkForPropositions(montant)){
                    //FAIRE PROPOSITIONS
                    self.doPropositions(montant, fondPropre);
                }else{
                    //console.log('impossible de fournir une proposition, montant < 50 000€');
                }
        
             },
              //DEFINIT SI ON PEUT CREER DES PROPOSITIONS (POUR LE MOMENT SI LE MONTANT >= 50000)
            isItOkForPropositions: function(montantVal){
                if(montantVal >= self.settings.sliderAmountPHmin){
                    return true;
                }else{
                    return false;
                }
            },

    

            //FAIRE DES PROPOSITIONS
            doPropositions: function(montantVal, fondPropreVal){
               //CALCUL DE LA QUOTITE
               var quotite = self.getQuotite(montantVal,fondPropreVal);
               //console.log("Quotite (%): "+quotite);
        
               //OBTENIR L'ENSEMBLE DES RESULTATS QUI CORRESPONDENT A LA QUOTITE
               var propositionsData = self.getPropositionsData(montantVal,quotite);
               //console.log(propositionsData);
        
               //RENDU HTML DES PROPOSITIONS
               self.renderPropositions(propositionsData, montantVal, fondPropreVal, self.montantTotal);
        
            },
            
            //CALCUL QUOTITE
            getQuotite: function (montantVal){
               var fraisNotaireVal = 0;
               var fondPropreVal = 0;
               /*
                * frais de notaire désactivé pour le calcule quotité
               if(isNotaire){
                   fraisNotaireVal = montantVal*fraisNotairePercent;
               }
               */
               self.montantTotal = montantVal + fraisNotaireVal;
        
               //console.log('Montant frais notaire = '+ fraisNotaireVal);
               //console.log('Montant Total = '+ montantTotal);
               if(self.isApport){
                    fondPropreVal = self.sliderApportPHScaledVal;
                    return 100 - ((fondPropreVal/self.montantTotal)*100);
               }else{
                    return 105;
               }
            },

            //TRIE + MATCH LES PROPOSITIONS SELON LES DIFFERENTS PRODUITS ET LA QUOTITE CALCULEE ET RETOURNE L OBJET
            getPropositionsData: function(montantVal,quotite){
                //CONVERTIT LA QUOTITE CALCULEE SELON LES "CATEGORIE DE QUOTITE"
                var quotiteData = self.getQuotiteData(quotite);
                //GENERE LES DATA DES PRODUITS QUI CORRESPONDENT A LA DEMANDE
                var matchedPropositions = {
                    'duree-30': [],
                    'duree-25': [],
                    'duree-20': [],
                    'duree-15': []
                }
        
                var propositionCounter = 0;
                $.each(self.jsonData, function(index,data){
                    if(quotiteData == data.quotite){
                        //matchedPropositions[data.productType].push(data);
                         if(self.isNotaire){
                            if(data.tauxNotaire){
                                matchedPropositions['duree-'+data.duration].push(data);
                                propositionCounter ++;
                            }
                        }else{
                           if(!data.tauxNotaire){ 
                            matchedPropositions['duree-'+data.duration].push(data);
                            propositionCounter ++;
                           }
                        }
                    }
                });
        
                //SI AUCUNE PROPOSITIONS
                if(propositionCounter == 0){
                    $('#offers').addClass('hide').prev().addClass('hide');
                    $('#noResults').removeClass('hide');
                }else{
                     $('#offers').removeClass('hide').prev().removeClass('hide');
                    $('#noResults').addClass('hide');
                }
        
                //console.table(matchedPropositions);
                return matchedPropositions;
        
            },
        
            //RETOURNE LA CATEGORIE DE QUOTITE
            getQuotiteData: function(q){
               if(q <= 80){
                   return 80;
               }
        
               if(q <= 100){
                   return 100;
               }
        
               return 100;
            },
        
            //GENERE LE RENDU DES PROPOSITIONS
            renderPropositions: function(propositionsData, montantVal, fondPropreVal, mntTotal){
                //30 ans
                self.generateListOffer('#propositions-d30', propositionsData['duree-30'], mntTotal, montantVal, fondPropreVal);
                //END 30 ans
                //25 ans
                self.generateListOffer('#propositions-d25', propositionsData['duree-25'], mntTotal, montantVal, fondPropreVal);
                //END 25 ans
                //20 ans
                self.generateListOffer('#propositions-d20', propositionsData['duree-20'], mntTotal, montantVal, fondPropreVal);
                //END 20 ans
                //15 ans
                self.generateListOffer('#propositions-d15', propositionsData['duree-15'], mntTotal, montantVal, fondPropreVal);
                //END 15 ans
        
            },
        
            //genere une colonne d'offre 
            generateListOffer: function(id, propositionsData, mntTotal, montantVal, fondPropreVal){
                var productList = ['Produit-Fixe','Produit-Variable-1/1/1', 'Produit-Variable-5/5/5','Produit-Variable-10/5/5','accordéon'];
                var html = '';
                var iteration = 0;
                $.each(propositionsData, function(index,data){
                    var blankIncrement = iteration;
                    while(data.productType !== productList[blankIncrement]){
                        html += self.renderBlankItem(iteration);
                        blankIncrement++;
                        iteration++;
                    }
            
                    var mensu = self.mensualite(mntTotal-fondPropreVal, data.duration*12, data.taux);
                    var productMobileType = self.productsName[self.langPrefix][data.productType];
                    var productMobileInfo = self.infobullePopupInfo[self.langPrefix][data.productType];
            
                    var classModulo = (iteration % 2 == 0) ? '' : 'modulo';
            
                    if(data.productType == "accordéon"){
                        productMobileType = self.productsName[self.langPrefix][data.productType];
                        productMobileInfo = self.infobullePopupInfo[self.langPrefix][data.productDefinition];
                        html += '<li class="'+classModulo+'" data-toggle="modal" data-target="#phProductModal" data-montant="'+montantVal+'" data-montantTotal="'+mntTotal+'" data-apport="'+fondPropreVal+'" data-mensualite="'+mensu+'" data-def="'+data.productDefinition+'" data-duration="'+data.duration+'" data-product="'+data.productDefinition+'" data-quotite="'+data.quotite+'" data-taux="'+data.taux+'" data-acc="'+data.acc+'">';
                    }else{
                        html += '<li class="'+classModulo+'" data-toggle="modal" data-target="#phProductModal" data-montant="'+montantVal+'" data-montantTotal="'+mntTotal+'" data-apport="'+fondPropreVal+'" data-mensualite="'+mensu+'" data-def="'+data.productDefinition+'" data-duration="'+data.duration+'" data-product="'+data.productType+'" data-quotite="'+data.quotite+'" data-taux="'+data.taux+'" data-acc="'+data.acc+'">';
             
                    }
            
                    html += '<p class="visible-xs-block mobilePHType"><span class="glyphicon glyphicon-info-sign" aria-hidden="true" data-toggle="tooltip" data-placement="bottom" title="Taux d\'intérêt fixe pendant toute la durée"></span> '+productMobileType.replace('*','')+'</p>';
                    html += '<p class="firstDesktopChild">'+self.trads['Mensualite'][self.langPrefix]+' <span>'+self.format(mensu)+'€</span></p>';
                    html += '<p>'+self.trads['Taux'][self.langPrefix]+' <span>'+self.format(data.taux)+'%</span></p>';
                    html += '<p class="btnOffer">'+self.trads['CTA'][self.langPrefix]+'<span class="arrowClick"></span><span class="glyphicon glyphicon-chevron-right"></span></p>';
                    html += '</li>';
                    iteration ++;
                });
        
                while(iteration < 5){
                    html += self.renderBlankItem(iteration);
                    iteration++;
                }
        
                $(id).html(html);
        
            },
        
            //GENERE LE RENDU DE PROPOSITION VIDE (COMBLER LES TROUS)
            renderBlankItem: function(iteration){
                var classModulo = (iteration % 2 == 0) ? '' : 'modulo';
                return '<li class="blankItem '+classModulo+'"></li>';
        
            }

  

		} );

		// A really lightweight plugin wrapper around the constructor,
		// preventing against multiple instantiations
		$.fn[ pluginName ] = function( options ) {
			return this.each( function() {
				if ( !$.data( this, "plugin_" + pluginName ) ) {
					$.data( this, "plugin_" +
						pluginName, new dpiSimPH( this, options ) );
				}
			} );
		};

} )( jQuery, window, document );