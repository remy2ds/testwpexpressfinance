const simulateur = (productType, csvUrlDir, langue) => {
    // CONFIGURATION VARIABLES
    /*************************/
    // Accronyme Products
    const productList = ['pat', 'ph', 'regr', 'regrph', 'pt','panew','panewoccase','paoccase','pe'];
    const productLegalList = ['PAT', 'PH', 'REGR','REGR-120Plus','REGRPH', 'PT','PAnew','PAnewoccase','PAoccase','PE'];
    //Liste des montants qui devront �tre incr�ment� de 1
    const montantListPlusOne = [5000, 7500, 10000, 15000, 20000];
    //DEFAULT CTA TEXT 
    const ctaDefaultText = document.getElementById('be2ds-cta').innerHTML || "Faites votre demande en ligne";
    // DELAIS POUR PASSER EN FIX (en pixel)
    const ctaOffsetDetectedPos = -56;

    /** 
     * GLOBAL VARIABLES (NE PAS EDITER A LA MAIN)
     */
    let isInit = false;
    let currentProductType = document.getElementById('be2ds-sim').getAttribute('data-product') || productType;
    let currentCsvUrlDir = csvUrlDir || "./../assets/data" ;
    let currentMontant = 0;
    let currentDuree = 0;
    let currentTaeg = 0;
    let currentMensu = 0;
    let currentAccro = currentProductType.toLowerCase();
    let currentLegalAccro = currentProductType;
    let currentLangue = langue || document.getElementsByTagName('html')[0].getAttribute('lang');
    let legalTextes = productLegalList.reduce((map,el)=>(map[el]=false, map),{});
    let productsData = productList.reduce((map,el)=>(map[el]=[], map),{});
    let ticking = false;
    let timerMinus;
    let timerMinusSpeedFactor = 1.0; //Initial SPEED * SPEED FACTOR => Applique un delais au long press via le setTimeout. (300ms * 1.0)
    let timerPlus;
    let timerPlusSpeedFactor = 1.0; //Initial SPEED * SPEED FACTOR => Applique un delais au long press via le setTimeout. (300ms * 1.0)
    let timerSpeedFactorMin = 0.426; //Valeur minimum que le SPEED FACTOR PEUT ATTEINDRE => (300ms * 0.426 => 127.8 => arrondi � 128) 
    let timerSpeedFactorAccelerator = 0.076; //Valeur soustraite du SPEED FACTOR � chaque changement de montant pdt un long press 
    
    const xhr = new XMLHttpRequest();
    const csvDelimiter = ';'
    
    
    
    /**
     *  CSV JAVASCRIPT CONVERTER TO ARRAY
     * @param  {} strData
     * @param  {} strDelimiter
     */
    const csvToArray = function ( strData, strDelimiter ){
        // Check to see if the delimiter is defined. If not,
        // then default to comma.
        strDelimiter = (strDelimiter || ",");

        // Create a regular expression to parse the CSV values.
        var objPattern = new RegExp(
            (
                // Delimiters.
                "(\\" + strDelimiter + "|\\r?\\n|\\r|^)" +

                // Quoted fields.
                "(?:\"([^\"]*(?:\"\"[^\"]*)*)\"|" +

                // Standard fields.
                "([^\"\\" + strDelimiter + "\\r\\n]*))"
            ),
            "gi"
            );


        // Create an array to hold our data. Give the array
        // a default empty first row.
        var arrData = [[]];

        // Create an array to hold our individual pattern
        // matching groups.
        var arrMatches = null;


        // Keep looping over the regular expression matches
        // until we can no longer find a match.
        while (arrMatches = objPattern.exec( strData )){

            // Get the delimiter that was found.
            var strMatchedDelimiter = arrMatches[ 1 ];

            // Check to see if the given delimiter has a length
            // (is not the start of string) and if it matches
            // field delimiter. If id does not, then we know
            // that this delimiter is a row delimiter.
            if (
                strMatchedDelimiter.length &&
                strMatchedDelimiter !== strDelimiter
                ){

                // Since we have reached a new row of data,
                // add an empty row to our data array.
                arrData.push( [] );

            }

            var strMatchedValue;

            // Now that we have our delimiter out of the way,
            // let's check to see which kind of value we
            // captured (quoted or unquoted).
            if (arrMatches[ 2 ]){

                // We found a quoted value. When we capture
                // this value, unescape any double quotes.
                strMatchedValue = arrMatches[ 2 ].replace(
                    new RegExp( "\"\"", "g" ),
                    "\""
                    );

            } else {

                // We found a non-quoted value.
                strMatchedValue = arrMatches[ 3 ];

            }


            // Now that we have our value string, let's add
            // it to the data array.
            arrData[ arrData.length - 1 ].push( strMatchedValue );
        }

        // Return the parsed data.
        return( arrData );
    }
    
    //QUERY PARAMS
    const getQueryParams = (param) => {
        var vars = {};
        window.location.href.replace( location.hash, '' ).replace( 
            /[?&]+([^=&]+)=?([^&]*)?/gi, // regexp
            function( m, key, value ) { // callback
                vars[key] = value !== undefined ? value : '';
            }
        );
    
        if ( param ) {
            return vars[param] ? vars[param] : null;	
        }
        return vars;
    };

    const queryParams = getQueryParams();
    let queryParamsStrArr = [];
    for (let prop in queryParams) {
        queryParamsStrArr.push(prop+'='+queryParams[prop]);
    }
    let action = document.getElementById('be2ds-sim').getAttribute('action');
    action = action + '?' + queryParamsStrArr.join('&');
    document.getElementById('be2ds-sim').setAttribute('action', action);
    
    /**
     * CALCUL MENSUALITE
     * @param  {} mnt
     * @param  {} dur
     * @param  {} taeg
     */
    const calculMensualite = (mnt,dur,taeg) => {
        let dur12=dur/12;
        let t100=taeg/100;
        let t101=1+t100;
        let d12=1/12;
        let buf1=Math.pow(t101,d12);
        let buf2=Math.pow( 1/t101,dur12);
        let mens=(mnt*(buf1-1))/(1-buf2);
        //let ag=(mens*dur)-mnt;
        //let tauxc=(ag*100)/(mnt*dur);
        return Math.floor(mens*100)/100;
    };

    const getCurrentLegalAccro = (type, dur) => {

        if(currentProductType == 'REGR'){
            if(dur > 120){
                return 'REGR-120Plus';
            }
        }

        if(currentProductType == "PAnew"){
            return 'PAnew';
        }
        if(currentProductType == "PAnewoccase"){
            return 'PAnewoccase';
        }
        if(currentProductType == "PAoccase"){
            return 'PAoccase';
        }
        return type.toUpperCase();

    };
    
    /**
     * XMLHttpRequest RESPONSE HANDLER
     */
    const dataLoaded = function(){
        //CHECK CODE HTTP
        if (this.status >= 200 && this.status < 300){
           //CONVERTIR LA REPONSE CSV EN UNE ARRAY JAVASCRIPT 
           productsData[currentAccro] = csvToArray(this.responseText, csvDelimiter);
           //SET LE FLAG LOADED A TRUE 
           isInit = true;
           //HIDE LOADING
           document.getElementById('be2ds-loaderContainer').classList.add('hide');
           //GENERE LES MONTANTS ET LES MENSUALITES DANS LEUR <SELECT> respectif.
           generateMontantsForCurrentProduct();
           generateMensualitesForCurrentProductAndMontant();
           updateLegalText();
        }else{
            throw 'une erreur s\'est produite durant le call ajax';
        }  
    };

    const legalLoaded = function(){
        //CHECK CODE HTTP
        if (this.status >= 200 && this.status < 300){
            legalTextes[currentLegalAccro] = this.responseText;
            document.getElementById('be2ds-loaderContainer').classList.add('hide');
            updateLegalText();
         }else{
             throw 'une erreur s\'est produite durant le call ajax du texte l�gal';
         }  
    }
    
    /**
     * AJAX FUNCTION POUR APPELLER UN CSV 
     * @param  {} url
     * @param  {} callback
     */
    const callUrl = (url, callback) => {
            let rand = Date.now();
            let urlFinal = url+'?v='+rand;
            xhr.abort(); //abandonne la requete si une requete �tait en cours
            xhr.onload = callback; //set le callback 
            xhr.open('GET', urlFinal, true); //setup nouvelle requete ajax
            xhr.setRequestHeader("Cache-Control", "no-cache, no-store, must-revalidate");
            xhr.setRequestHeader("Pragma", "no-cache");
            xhr.setRequestHeader("Expires", "0");
            xhr.send(); //executer le call ajax
    }

    /**
     * INITIALISATION DU SIMULATEUR
     */
    const init = () => {
        // Si le sim n'est pas init
        if(!isInit){
           //Call ajax vers le csv 
           callUrl(`${currentCsvUrlDir}/${currentProductType}.csv`, dataLoaded);
           document.getElementById('be2ds-products').setAttribute('value', currentProductType);

           //Ajout des listener "change" sur les <select>
           //document.getElementById('be2ds-products').addEventListener('change', choiceProductHandler);  
           document.querySelectorAll('.productsList a').forEach((el,i) => {
            el.addEventListener('click', choiceProductHandler);
           })
           document.getElementById('be2ds-type-auto').addEventListener('change', choiceSubProductHandler);  
           document.getElementById('be2ds-type-travaux').addEventListener('change', choiceSubProductHandler);  
           document.getElementById('be2ds-montant').addEventListener('change', choixProductMontantHandler);  
           document.getElementById('be2ds-mensu').addEventListener('change', choixProductMensuHandler);
           
           //Ajout des listener "click" sur les boutons + et - entourant les <select>
           document.querySelectorAll('#be2ds-sim .minus').forEach( el => {
               el.addEventListener('click', minusBtnHandler);
               el.addEventListener('touchstart', minusBtnTouchStartHandler);
            });
           document.querySelectorAll('#be2ds-sim .plus').forEach( el => {
               el.addEventListener('click', plusBtnHandler);
               el.addEventListener('touchstart', plusBtnTouchStartHandler);
            });



           //SCROLL LISTENER FOR CTA (COMMENT TO DISABLE)
           document.addEventListener('scroll', scrollHandler);
        }
    }

    const setProductActive = (el) => {
        document.querySelectorAll('.productsList>li').forEach((ele) =>{
            ele.classList.remove('active');
        });
        el.classList.add('active');
        
    }
    /**
     * EVENT CHANGE CHOIX DE PRODUIT 
     * @param  {} e
     */
    const choiceProductHandler = (e) => {
            e.preventDefault();
            currentProductType = e.target.getAttribute('data-product');
            currentAccro = currentProductType.toLowerCase();
            document.getElementById('be2ds-products').setAttribute('value', currentProductType);
            if(currentAccro === "panew" || currentAccro === "panewoccase" || currentAccro === "paoccase"){
                document.getElementById('be2ds-type-auto-container').classList.remove('d-none');
                document.getElementById('be2ds-type-auto').value = currentProductType;
            }else{
                document.getElementById('be2ds-type-auto-container').classList.add('d-none');
            } 
            if(currentAccro === "pt" || currentAccro === "pe"){
                document.getElementById('be2ds-type-travaux-container').classList.remove('d-none');
                document.getElementById('be2ds-type-travaux').value = currentProductType;
            }else{
                document.getElementById('be2ds-type-travaux-container').classList.add('d-none');
            } 
            //SI LES DATA NE SONT PAS PRESENTES POUR CE PRODUIT ON VA DEMANDER LE CSV AU SERVER 
            if(productsData[currentAccro].length <= 0){
                // ON AFFICHE LE LOADER
                document.getElementById('be2ds-loaderContainer').classList.remove('hide');
                callUrl(`${currentCsvUrlDir}/${currentProductType}.csv`, dataLoaded);
                setProductActive(e.target.parentNode);
            }else{ //SINON ON GENERE DIRECTEMENT LES MONTANTS ET LES MENSUALITES
                generateMontantsForCurrentProduct();
                generateMensualitesForCurrentProductAndMontant();
                updateLegalText();
                setProductActive(e.target.parentNode);

            }
    }

    /**
     * EVENT CHANGE CHOIX DE PRODUIT 
     * @param  {} e
     */
    const choiceSubProductHandler = (e) => {
        e.preventDefault();
        currentProductType = e.target.value;
        currentAccro = currentProductType.toLowerCase();
        document.getElementById('be2ds-products').setAttribute('value', currentProductType);
        //SI LES DATA NE SONT PAS PRESENTES POUR CE PRODUIT ON VA DEMANDER LE CSV AU SERVER 
        if(productsData[currentAccro].length <= 0){
            // ON AFFICHE LE LOADER
            document.getElementById('be2ds-loaderContainer').classList.remove('hide');
            callUrl(`${currentCsvUrlDir}/${currentProductType}.csv`, dataLoaded);
            //setProductActive(e.target.parentNode);
        }else{ //SINON ON GENERE DIRECTEMENT LES MONTANTS ET LES MENSUALITES
            generateMontantsForCurrentProduct();
            generateMensualitesForCurrentProductAndMontant();
            updateLegalText();
            //setProductActive(e.target.parentNode);

        }
}
    /**
     * GENERE LES MONTANTS DU PRODUIT CHOISI ET APPLIQUE LA SELECTION DU MONTANT INITIAL
     */
    const generateMontantsForCurrentProduct = () =>{
        // console.log('generateMontantsForCurrentProduct');
        let montantSelect = document.getElementById('be2ds-montant');
        let l = productsData[currentAccro].length;

        // VIDE LE <SELECT> DES MONTANTS 
        montantSelect.innerHTML = '';

        // CREE UN OBJET PERMETTANT DE CREE LES DIFFERENTS MONTANT
        let product = {
            type: productsData[currentAccro][0][0],
            name: productsData[currentAccro][0][1],
            step: parseInt(productsData[currentAccro][0][10]),
            minMontant : (productsData[currentAccro][0][4] !== "") ? parseInt(productsData[currentAccro][0][4]) : parseInt(productsData[currentAccro][2][0]),
            maxMontant : (productsData[currentAccro][0][6] !== "") ? parseInt(productsData[currentAccro][0][6]) : parseInt(productsData[currentAccro][l-1][1]),
            initMontant : (productsData[currentAccro][0][8] !== "") ? parseInt(productsData[currentAccro][0][8]) : parseInt(productsData[currentAccro][2][0]),
        }
        product.initMontant = adjustMontantFct(product.initMontant);

        let res = '';
        // GENERE LES <OPTION> POUR LE <SELECT> MONTANT
        for(let i = product.minMontant; i<= product.maxMontant; i+=product.step){
            let montant = adjustMontantFct(i);
            res += `<option value="${montant}">${new Intl.NumberFormat('fr-BE', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0, minimumFractionDigits: 0 }).format(montant)}</option>`;
            if((i + product.step) > product.maxMontant && i !== product.maxMontant){
                res += `<option value="${product.maxMontant}">${new Intl.NumberFormat('fr-BE', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0, minimumFractionDigits: 0 }).format(product.maxMontant)}</option>`;
            }
        }
        montantSelect.innerHTML = res;
        // MET A JOUR LE CURRENT MONTANT ET MET A JOUR LE <SELECT> AVEC LA VALEUR INITIAL SELECTIONNEE
        currentMontant = product.initMontant;
        montantSelect.value = product.initMontant;
    }

    /**
     * EVENT CHANGE CHOIX DU MONTANT 
     */
    const choixProductMontantHandler = () => {
        let montant = document.getElementById('be2ds-montant').value;
        currentMontant = montant;

        // GENERE LES MENSUALITES POUR CE MONTANT
        generateMensualitesForCurrentProductAndMontant();
        
    }

    /**
     * GENERE PAR ORDRE CROISSANT LES MENSUALITES DU PRODUIT+MONTANT CHOISI 
     */
    const generateMensualitesForCurrentProductAndMontant = () => {
        //console.log('generateMensualitesForCurrentProductAndMontant');
        let l = productsData[currentAccro].length;
        let maxMontant = (productsData[currentAccro][0][6] !== "") ? parseInt(productsData[currentAccro][0][6]) : parseInt(productsData[currentAccro][l-1][1]);
        let tauxArr;

        //GET LA LIGNE DE TAUX CORRESPONDANT AU MONTANT
        for(let i=2; i<l; i++){
            let productItem =  productsData[currentAccro][i].concat();
            if((parseInt(productItem[0]) <= currentMontant) && (parseInt(productItem[1]) >= currentMontant)){
                tauxArr = productItem.splice(2);
            }
        }

        //DEFINI L OBJECT PRODUCT
        let product = {
            type: productsData[currentAccro][0][0],
            name: productsData[currentAccro][0][1],
            dureeArr : productsData[currentAccro][1].reduce((map,el,index) => ((index>1)?map.push(parseInt(el)):'', map),[]),
            tauxArr: tauxArr,
        }

        //GENERE UNE ARRAY D'OBJET MENSUALITE
        let mensualiteArr = [];
        for(let j=0; j<product.dureeArr.length; j++){
            //console.log("dur�e / taux", `${product.dureeArr[j]} / ${product.tauxArr[j]}`);
            mensualiteArr.push({
                mensu: calculMensualite(currentMontant, product.dureeArr[j], parseFloat(product.tauxArr[j])),
                duree: product.dureeArr[j],
                taeg: parseFloat(product.tauxArr[j]),
            });
        }
        //TRIE LES MENSUALITE PAR ORDRE CROISSANT
        mensualiteArr.sort((a,b) => (a.mensu - b.mensu));
        //console.log('mensualiteArr',mensualiteArr);

        // CREE LES <OPTION> DU <SELECT> DES MENSUALITES 
        let mensuSelect = document.getElementById('be2ds-mensu');
        // ON VIDE LE CONTENU DU SELECT MENSUALITE
        mensuSelect.innerHTML = '';
        // OPTION PAR DEFAUT = MENSUALITE AVEC LA DUREE LA PLUS COURTE
        const isValidMensuEntry = (entry) => (
            entry
            && Number.isFinite(Number(entry.mensu))
            && Number.isFinite(Number(entry.taeg))
            && Number.isFinite(Number(entry.duree))
        );
        let defaultMensuIndex = mensualiteArr.reduce((bestIndex, el, index, arr) => {
            if(!isValidMensuEntry(el)){
                return bestIndex;
            }
            if(bestIndex === -1){
                return index;
            }
            return (isValidMensuEntry(arr[index + 1]) && Number(el.duree) < Number(arr[index + 1].duree)) ? index : bestIndex;
        }, -1);
        if(defaultMensuIndex === -1){
            defaultMensuIndex = mensualiteArr.findIndex(isValidMensuEntry);
        }
        // ON REINJECTE CHAQUE <OPTION> DU <SELECT> DES MENSUALITES
        let res = '';
        mensualiteArr.forEach((el,index) => {
            if(isValidMensuEntry(el)){
                if(index === defaultMensuIndex){
                    currentDuree = el.duree;
                    currentTaeg = el.taeg;
                    currentMensu = el.mensu;
                    mensuSelect.setAttribute('duree', currentDuree);
                    mensuSelect.setAttribute('taeg', currentTaeg);
                }
                let selectedAttr = (index === defaultMensuIndex) ? ' selected="selected"' : '';
                res += `<option value="${el.mensu}" data-duree="${el.duree}" data-rate="${el.taeg}"${selectedAttr}>${new Intl.NumberFormat('fr-BE', { style: 'currency', currency: 'EUR' }).format(el.mensu)} en ${el.duree} mois</option>`; 
            }
        });
        mensuSelect.innerHTML = res;
        updateResume(currentMontant, currentDuree, currentMensu, currentTaeg);
    }
    /**
     * UPDATE LE RESUME DE LA DEMANDE ET MET A JOUR LES <input> hidden 'duree, taeg'
     * @param  {} mnt
     * @param  {} duree
     * @param  {} mensu
     * @param  {} taeg
     */
    const updateResume = (mnt, duree, mensu, taeg) => {
        document.getElementById('be2ds-duree').value = duree;
        document.getElementById('be2ds-taeg').value = taeg;

        document.getElementById('be2ds-montant-label').innerHTML = new Intl.NumberFormat('fr-BE', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0, minimumFractionDigits: 0 }).format(mnt);
        document.getElementById('be2ds-duree-label').innerHTML = `${duree} mois`;
        document.getElementById('be2ds-mensu-label').innerHTML = new Intl.NumberFormat('fr-BE', { style: 'currency', currency: 'EUR' }).format(mensu);
        document.getElementById('be2ds-taeg-label').innerHTML = `${new Intl.NumberFormat('fr-BE').format(taeg)}%`;
        //document.getElementById('be2ds-taux-debiteur-fixe-label').innerHTML = `${new Intl.NumberFormat('fr-BE').format(taeg)}%`;
        document.getElementById('be2ds-total-label').innerHTML = new Intl.NumberFormat('fr-BE', { style: 'currency', currency: 'EUR' }).format(mensu*duree);
        document.getElementById('be2ds-cta-fixed').innerHTML = `Faites votre demande de <strong>${new Intl.NumberFormat('fr-BE', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0, minimumFractionDigits: 0}).format(currentMontant)}</strong> <br class="d-block d-sm-none" />pour <strong>${new Intl.NumberFormat('fr-BE', { style: 'currency', currency: 'EUR' }).format(currentMensu)}/mois</strong>`;
        currentLegalAccro = getCurrentLegalAccro(currentAccro, duree);
        updateLegalText();
        

    }

    /**
     * EVENT CHANGE CHOIX DE LA MENSU 
     */
     const choixProductMensuHandler = function(e){
        let optionEl = this.options[this.selectedIndex];
        currentMensu = optionEl.getAttribute('value');
        currentDuree = optionEl.getAttribute('data-duree');
        currentTaeg = optionEl.getAttribute('data-rate');

        // UPDATE LE RESUME DE LA DEMANDE
        updateResume(currentMontant, currentDuree, currentMensu, currentTaeg);
    }
    
    /**
     * MINUS "-" BTN HANDLER
     * @param  {} e
     */
    const minusBtnHandler = function(e){
        //console.log(e.target.nextElementSibling.firstElementChild);
        let select = e.target.nextElementSibling;
        let i = select.selectedIndex;
        if(i > 0){
            select.selectedIndex = i-1;
            select.dispatchEvent(new Event('change'));
        }
    }

    const minusBtnTouchStartHandler = function(e){
        e.preventDefault();
        if (e.touches.length == 1) {
            e.target.addEventListener('touchcancel', minusBtnTouchCancelHandler);
            e.target.addEventListener('touchend', minusBtnTouchEndHandler);
            timerMinus = setTimeout(decrementSelectIndex.bind(null,e.target), 0);
        }
    }

    const minusBtnTouchEndHandler = function(e){
        e.preventDefault();
        clearTimeout(timerMinus);
        timerMinusSpeedFactor = 1.0;
        e.target.classList.remove('actif');
        e.target.removeEventListener('touchcancel', minusBtnTouchCancelHandler);
        e.target.removeEventListener('touchend', minusBtnTouchEndHandler);
    }

    const minusBtnTouchCancelHandler = function(e){
        clearTimeout(timerMinus);
        timerMinusSpeedFactor = 1.0;
        e.target.classList.remove('actif');
        e.target.removeEventListener('touchcancel', minusBtnTouchCancelHandler);
        e.target.removeEventListener('touchend', minusBtnTouchEndHandler);
    }

    const decrementSelectIndex = (target) => {
        target.classList.add('actif');
        let select = target.nextElementSibling;
        let i = select.selectedIndex;
        let delay = 300;
        if(i > 0){
            select.selectedIndex = i-1;
            select.dispatchEvent(new Event('change'));
            delay *= timerMinusSpeedFactor;
            timerMinusSpeedFactor = (timerMinusSpeedFactor > timerSpeedFactorMin)? timerMinusSpeedFactor - timerSpeedFactorAccelerator: timerMinusSpeedFactor;
        }
        timerMinus = setTimeout(decrementSelectIndex.bind(null,target), Math.round(delay));
    }

    /**
     * PLUS "+" BTN HANDLER
     * @param  {} e
     */
    const plusBtnHandler = function(e){
        let select = e.target.previousElementSibling;
        let i = select.selectedIndex;
        let l = select.options.length;
        if(i < (l-1)){
            select.selectedIndex += 1;
            select.dispatchEvent(new Event('change'));
        }
    }

    const plusBtnTouchStartHandler = function(e){
        e.preventDefault();
        if (e.touches.length == 1) {
            e.target.addEventListener('touchcancel', plusBtnTouchCancelHandler);
            e.target.addEventListener('touchend', plusBtnTouchEndHandler);
            timerPlus = setTimeout(incrementSelectIndex.bind(null,e.target), 0);
        }

    }

    const plusBtnTouchEndHandler = function(e){
        e.preventDefault();
        clearTimeout(timerPlus);
        timerPlusSpeedFactor = 1.0;
        e.target.classList.remove('actif');
        e.target.removeEventListener('touchcancel', plusBtnTouchCancelHandler);
        e.target.removeEventListener('touchend', plusBtnTouchEndHandler);
    }

    const plusBtnTouchCancelHandler = function(e){
        clearTimeout(timerPlus);
        timerPlusSpeedFactor = 1.0;
        e.target.classList.remove('actif');
        e.target.removeEventListener('touchcancel', plusBtnTouchCancelHandler);
        e.target.removeEventListener('touchend', plusBtnTouchEndHandler);
    }

    const incrementSelectIndex = (target) => {
        target.classList.add('actif');
        let select = target.previousElementSibling;
        let i = select.selectedIndex;
        let l = select.options.length;
        let delay = 300;
        if(i < (l-1)){
            select.selectedIndex += 1;
            select.dispatchEvent(new Event('change'));
            delay *= timerPlusSpeedFactor;
            timerPlusSpeedFactor = (timerPlusSpeedFactor > timerSpeedFactorMin)? timerPlusSpeedFactor - timerSpeedFactorAccelerator: timerPlusSpeedFactor; 
            
        }
        timerPlus = setTimeout(incrementSelectIndex.bind(null,target), Math.round(delay));
    }
    
    /**
     * ADD +1 � tous les montants sp�cifi�s dans l'array "montantListPlusOne" 
     * @param  {} montant
     */
    const adjustMontantFct = (montant) => ((montantListPlusOne.includes(montant)? montant+1 : montant ));
    
    /**
     * UPDATE LEGAL TEXT 
     */
    const updateLegalText = () => {
        if(legalTextes[currentLegalAccro] === false){
            callUrl(`${currentCsvUrlDir}/${currentLegalAccro}-${currentLangue}.txt`, legalLoaded);
        }else{
            let legalTxtElements = document.querySelectorAll('.be2ds-legaltxt').forEach(el => el.innerHTML = legalTextes[currentLegalAccro]);    
        }
    }

    /**
     * SCROLLING PAGE LISTENER OPTIMISER AVEC ANIMATION FRAME 
     */
    const scrollHandler = (e) => {
        //NOMBRE DE PIXEL SCROLLE VERTICALEMENT 
        let lastKnownScrollPosition = Math.round(window.pageYOffset);
        //SI LE THRORRLING OK
        if (!ticking) {
        window.requestAnimationFrame(function() {
            //ON CHECK SI ON PEUT CHARGER D AUTRE RESULTAT EN FONCTION DU SCROLL
            DoCTAInFixed(lastKnownScrollPosition);
            //ON DELOCK LA FONCTION
            ticking = false;
        });
        //ON LOCK LA FONCTION JSQ A LA PROCHAINE REQUESTANIMATIONFRAME
        ticking = true;
        }
    }
    /**
     * CONTROLE LE POSITIONNEMENT DU CTA EN FONCTION DU SCROLL SUR LA PAGE.
     * @param  {} pos
     */
    const DoCTAInFixed = (pos) => {
        let ctaBtn = document.getElementById('be2ds-cta');
        let ctaBtnFixed = document.getElementById('be2ds-cta-fixed');
        let ctaPos = ctaBtn.getBoundingClientRect();

        //SI LE CTA A LA CLASSE FIXED
        if(ctaBtnFixed.classList.contains('be2ds-show')){
            //CHECK SI LA POS DE SCROLL EST + PETITE QUE SA POSITION DANS LE FLOW
            if(ctaPos.top > ctaOffsetDetectedPos){
                //ON RETIRE LA CLASSE FIXED
                ctaBtnFixed.classList.remove('be2ds-show');
                //ON REMET LE TEXT PAR DEFAULT DU CTA
                //ctaBtnFixed.innerHTML = ctaDefaultText;
            }
        }else{ //SINON
            // SI LE CTA SORT DE L ECRAN ON LE PASSE EN FIXED
            if(ctaPos.top < ctaOffsetDetectedPos){
                //ON AJOUTE LA CLASSE FIXED
                ctaBtnFixed.classList.add('be2ds-show');
                //ON MET LE TEXTE DEDIE POUR LE CTA FIXED AVEC LE MONTANT ET LA MENSU DU SIMULATEUR
                ctaBtnFixed.innerHTML = `Faites votre demande de <strong>${new Intl.NumberFormat('fr-BE', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0, minimumFractionDigits: 0}).format(currentMontant)}</strong> <br class="d-block d-sm-none" />pour <strong>${new Intl.NumberFormat('fr-BE', { style: 'currency', currency: 'EUR' }).format(currentMensu)}/mois</strong>`;
            }
        }
    }

    // START INITIALISATION
    init();
};
/**
 * DEMARRAGE DU SIM AU DOM READY
 * @param  {} 'DOMContentLoaded'
 * @param  {} function(
 */
document.addEventListener('DOMContentLoaded' , function(){
    // EXECUTE LE SIMULATEUR
    var lang = document.getElementsByTagName('html')[0].getAttribute('lang');
    //console.log('lang',lang);
    if( document.getElementById("be2ds-sim"))
    {
        simulateur('PAT', '/TauxLoan', lang);
    }
})
