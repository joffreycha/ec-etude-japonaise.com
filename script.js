// Fonction destinée à remplacer le "LI:hover" pour IE 6
        sfHover = function() {
            var sfEls = document.getElementsByTagName("li");
            for (var i=0; i<sfEls.length; i++) {
				sfEls[i].onmouseover = function() {
                this.className = this.className.replace(new RegExp(" sfhover"), "");
                this.className += " sfhover";
              }
              sfEls[i].onmouseout = function() {
                this.className = this.className.replace(new RegExp(" sfhover"), "");
              }
             }
        }
        if (window.attachEvent) window.attachEvent("onload", sfHover);
        
		
		// Fonction destinée à remplacer le "LI:active" pour IE 6
        sfActive = function() {
            var sfEls = document.getElementsByTagName("ul");
            for (var i=0; i<sfEls.length; i++) {
				sfEls[i].onmousedown = function() {
                this.className = this.className.replace(new RegExp(" sfactive"), "");
	            this.className += " sfactive";
              }
			  sfEls[i].onmouseup = function() {
                this.className = this.className.replace(new RegExp(" sfactive"), "");
              }
             }
        }
        if (window.attachEvent) window.attachEvent("onload", sfActive);
		
		
		// Fonction destinée à remplacer le "LI:focus" pour IE 6
        sfFocus = function() {
            var sfEls = document.getElementsByTagName("ul");
            for (var i=0; i<sfEls.length; i++) {
				sfEls[i].onfocus = function() {
                this.className = this.className.replace(new RegExp(" sffocus"), "");
                this.className += " sffocus";
              }
              sfEls[i].onblur = function() {
                this.className = this.className.replace(new RegExp(" sffocus"), "");
              }
             }
        }
        if (window.attachEvent) window.attachEvent("onload", sfFocus);