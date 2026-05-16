<script type="text/javascript">
		YAHOO.namespace("navSel.container");
		YAHOO.util.Event.onDOMReady(function () {
	
			// Remove progressively enhanced content class, just before creating the module
			YAHOO.util.Dom.removeClass("navSelect", "yui-pe-content");
			
			var navHeight = YAHOO.util.Dom.getStyle('navigation', 'height').replace('px', '');
			var headerHeight = YAHOO.util.Dom.getStyle('subHeader', 'height').replace('px', '');
			var navSelHeight = YAHOO.util.Dom.getStyle('navSelect', 'height').replace('px', '');
			YAHOO.util.Dom.setStyle('navPanel', 'height', (navHeight-headerHeight-navSelHeight) + "px");
	
			YAHOO.navSel.container.navSelect = new YAHOO.widget.Module("navSelect", { visible: true });

			YAHOO.navSel.container.navSelect.render();
			
			var currMTSHValue = YAHOO.util.Cookie.get("mjisTreeShowHide");
			
			if (currMTSHValue=="")
			{
				currMTSHValue="Yes"
			}
			
			if (currMTSHValue=="Yes")
			{
				YAHOO.util.Dom.setStyle('navSelect', 'display', 'block');
				var navHeight = YAHOO.util.Dom.getStyle('navigation', 'height').replace('px', '');
				var headerHeight = YAHOO.util.Dom.getStyle('subHeader', 'height').replace('px', '');
				var navSelHeight = YAHOO.util.Dom.getStyle('navSelect', 'height').replace('px', '');
				YAHOO.util.Dom.setStyle('navPanel', 'height', (navHeight-headerHeight-navSelHeight+6) + "px");
			}else{
				var navHeight = YAHOO.util.Dom.getStyle('navigation', 'height').replace('px', '');
				var headerHeight = YAHOO.util.Dom.getStyle('subHeader', 'height').replace('px', '');
				YAHOO.util.Dom.setStyle('navSelect', 'display', 'none');
				YAHOO.util.Dom.setStyle('navPanel', 'height', (navHeight-headerHeight-5) + "px");
			}
			
			var hideNavSelectContainer = function(o)
			{
				var navHeight = YAHOO.util.Dom.getStyle('navigation', 'height').replace('px', '');
				var headerHeight = YAHOO.util.Dom.getStyle('subHeader', 'height').replace('px', '');
				YAHOO.util.Dom.setStyle('navSelect', 'display', 'none');
				YAHOO.util.Dom.setStyle('navPanel', 'height', (navHeight-headerHeight-30) + "px");
				YAHOO.util.Cookie.set("mjisTreeShowHide", "No");
			};
			
			var showNavSelectContainer = function(o)
			{
				YAHOO.util.Dom.setStyle('navSelect', 'display', 'block');
				var navHeight = YAHOO.util.Dom.getStyle('navigation', 'height').replace('px', '');
				var headerHeight = YAHOO.util.Dom.getStyle('subHeader', 'height').replace('px', '');
				var navSelHeight = YAHOO.util.Dom.getStyle('navSelect', 'height').replace('px', '');
				YAHOO.util.Dom.setStyle('navPanel', 'height', (navHeight-headerHeight-navSelHeight) + "px");
				YAHOO.util.Cookie.set("mjisTreeShowHide", "Yes");
			};
	
			YAHOO.util.Event.addListener("showNavSelect", "click", showNavSelectContainer, YAHOO.navSel.container.navSelect, true);
			YAHOO.util.Event.addListener("hideNavSelect", "click", hideNavSelectContainer, YAHOO.navSel.container.navSelect, true);
		});
            
        function resizeWindow() 
        {
            var windowHeight = getWindowHeight();
            var hContent = document.getElementById('content').offsetHeight;
            if(hContent < (windowHeight - 120)){
                document.getElementById("content").style.height = (windowHeight - 110) + "px";
                document.getElementById("contentPanel").style.height = (windowHeight - 160) + "px";
            }
            document.getElementById("navigation").style.height = (windowHeight - 110) + "px";
        }
  
        function getWindowHeight() 
        {
            var windowHeight=0;
            if (typeof(window.innerHeight)=='number') 
            {
                windowHeight = window.innerHeight;
            }
            else {
                if (document.documentElement && document.documentElement.clientHeight) 
                {
                    windowHeight = document.documentElement.clientHeight;
                }
                else 
                {
                    if (document.body && document.body.clientHeight) 
                    {
                        windowHeight = document.body.clientHeight;
                    }
                }
            }
            return windowHeight;
        }
    </script>
    


<script type="text/javascript">
    $(document).ready(function(){

		// Javascript method's body can be found in assets/js/demos.js
        
        if( $('#dailySalesChart').length != 0 || $('#completedTasksChart').length != 0 || $('#websiteViewsChart').length != 0 || $('#colouredRoundedLineChart').length != 0 || $('#colouredRoundedLineChart2').length != 0 || $('#colouredBarsChart').length != 0 || $('#colouredBarsChart2').length != 0 || $('#multipleBarsChart').length != 0 ){
            


            /* ----------==========     Completed Tasks Chart initialization    ==========---------- */

            dataCompletedTasksChart = {
                labels: [<?=$name_?>],
                series: [
                    [<?=$jum_?>]
                ]
            };

            optionsCompletedTasksChart = {
                lineSmooth: Chartist.Interpolation.cardinal({
                    tension: 0
                }),
				
				seriesBarDistance: 10,
                axisX: {
                    showGrid: true
                },
                height: '180px'
            }

            var completedTasksChart = new Chartist.Line('#completedTasksChart', dataCompletedTasksChart, optionsCompletedTasksChart);

            // start animation for the Completed Tasks Chart - Line Chart
            md.startAnimationForLineChart(completedTasksChart);


            /* ----------==========     Emails Subscription Chart initialization    ==========---------- */

            var dataWebsiteViewsChart = {
              labels: [<?=$name__?>],
              series: [
                [<?=$jum__?>]

              ]
            };
            var optionsWebsiteViewsChart = {
                axisX: {
                    showGrid: false
                },
                
				seriesBarDistance: 10,
                axisX: {
                    showGrid: false
                },
                height: '180px'
            };
            var responsiveOptions = [
              ['screen and (max-width: 640px)', {
                seriesBarDistance: 5,
                axisX: {
                  labelInterpolationFnc: function (value) {
                    return value[0];
                  }
                }
              }]
			  
			  
            ];
            var websiteViewsChart = Chartist.Bar('#websiteViewsChart', dataWebsiteViewsChart, optionsWebsiteViewsChart, responsiveOptions);

            //start animation for the Emails Subscription Chart
            md.startAnimationForBarChart(websiteViewsChart);
			
			
			
			
			
			/* ----------==========     Daily Sales Chart initialization    ==========---------- */

            dataDailySalesChart = {
                labels: [<?=$name?>],
                series: [
                    [<?=$jum?>]
                ]
            };

            optionsDailySalesChart = {
                lineSmooth: Chartist.Interpolation.cardinal({
                    tension: 0
                }),
                
				seriesBarDistance: 10,
                axisX: {
                    showGrid: true
                },
                height: '180px'
            }

            var dailySalesChart = new Chartist.Line('#dailySalesChart', dataDailySalesChart, optionsDailySalesChart);

            md.startAnimationForLineChart(dailySalesChart);


            


            /*  **************** Coloured Rounded Line Chart - Line Chart ******************** */


            dataColouredRoundedLineChart = {
              labels: [<?=$name1?>],
              series: [
                [<?=$jum1?>]
              ]
            };

            optionsColouredRoundedLineChart = {
              lineSmooth: Chartist.Interpolation.cardinal({
                  tension: 10
              }),
              axisY: {
                  showGrid: true,
                  offset: 40
              },
              axisX: {
                  showGrid: false,
              },
              
			  seriesBarDistance: 10,
                axisX: {
                    showGrid: false
                },
                height: '300px'
            };


            var colouredRoundedLineChart = new Chartist.Line('#colouredRoundedLineChart', dataColouredRoundedLineChart, optionsColouredRoundedLineChart);

            md.startAnimationForLineChart(colouredRoundedLineChart);
			
			/*  **************** Coloured Rounded Line Chart - Line Chart ******************** */


            dataColouredRoundedLineChart2 = {
              labels: [<?=$name2?>],
              series: [
                [<?=$jum2?>]
              ]
            };

            optionsColouredRoundedLineChart2 = {
              lineSmooth: Chartist.Interpolation.cardinal({
                  tension: 10
              }),
              axisY: {
                  showGrid: true,
                  offset: 40
              },
              axisX: {
                  showGrid: false,
              },

			  
			  seriesBarDistance: 10,
                axisX: {
                    showGrid: false
                },
                height: '300px'
            };


            var colouredRoundedLineChart2 = new Chartist.Line('#colouredRoundedLineChart2', dataColouredRoundedLineChart2, optionsColouredRoundedLineChart2);

            md.startAnimationForLineChart(colouredRoundedLineChart2);


            /*  **************** Coloured Rounded Line Chart - Line Chart ******************** */


            dataColouredBarsChart = {
              labels: [<?=$name4?>],
              series: [
                [<?=$jumd4?>],
                [<?=$jumc4?>],
                [<?=$jums4?>]
              ]
            };

            optionsColouredBarsChart = {
              lineSmooth: Chartist.Interpolation.cardinal({
                  tension: 10
              }),
              axisY: {
                  showGrid: true,
                  offset: 40
              },
              axisX: {
                  showGrid: false,
              },
              low: 0,
              high: 10000,
              showPoint: true,
              height: '300px'
            };
			
			var optionsMultipleBarsChart = {
                seriesBarDistance: 10,
                axisX: {
                    showGrid: false
                },
                height: '300px'
            };

            var responsiveOptionsMultipleBarsChart = [
              ['screen and (max-width: 640px)', {
                seriesBarDistance: 5,
                axisX: {
                  labelInterpolationFnc: function (value) {
                    return value[0];
                  }
                }
              }]
            ];



            var colouredBarsChart = new Chartist.Line('#colouredBarsChart', dataColouredBarsChart, optionsMultipleBarsChart, responsiveOptionsMultipleBarsChart);

            md.startAnimationForLineChart(colouredBarsChart);
			
			
			/*  **************** Coloured Rounded Line Chart - Line Chart ******************** */


            dataColouredBarsChart2 = {
              labels: [<?=$name6?>],
              series: [
                [<?=$jumd6?>],
                [<?=$jumc6?>],
                [<?=$jums6?>]
              ]
            };

            optionsColouredBarsChart2 = {
              lineSmooth: Chartist.Interpolation.cardinal({
                  tension: 10
              }),
              axisY: {
                  showGrid: true,
                  offset: 40
              },
              axisX: {
                  showGrid: false,
              },
              low: 0,
              high: 10000,
              showPoint: true,
              height: '300px'
            };
			
			var optionsMultipleBarsChart2 = {
                seriesBarDistance: 10,
                axisX: {
                    showGrid: false
                },
                height: '300px'
            };

            var responsiveOptionsMultipleBarsChart2 = [
              ['screen and (max-width: 640px)', {
                seriesBarDistance: 5,
                axisX: {
                  labelInterpolationFnc: function (value) {
                    return value[0];
                  }
                }
              }]
            ];



            var colouredBarsChart2 = new Chartist.Line('#colouredBarsChart2', dataColouredBarsChart2, optionsMultipleBarsChart2, responsiveOptionsMultipleBarsChart2);

            md.startAnimationForLineChart(colouredBarsChart2);




            /*  **************** Public Preferences - Pie Chart ******************** */

            var dataPreferences = {
                labels: [<?=$name5?>],
                series: [<?=$jum5?>]
            };

            var optionsPreferences = {
                height: '230px'
            };

            Chartist.Pie('#chartPreferences', dataPreferences, optionsPreferences);
			
			/*  **************** Public Preferences - Pie Chart ******************** */

            var dataPreferences2 = {
                labels: [<?=$name7?>],
                series: [<?=$jum7?>]
            };

            var optionsPreferences2 = {
                height: '230px'
            };

            Chartist.Pie('#chartPreferences2', dataPreferences2, optionsPreferences2);

            /*  **************** Simple Bar Chart - barchart ******************** */

            var dataSimpleBarChart = {
              labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mai', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
              series: [
                [542, 443, 320, 780, 553, 453, 326, 434, 568, 610, 756, 895]
              ]
            };

            var optionsSimpleBarChart = {
              seriesBarDistance: 10,
              axisX: {
                showGrid: false
              }
            };

            var responsiveOptionsSimpleBarChart = [
              ['screen and (max-width: 640px)', {
                seriesBarDistance: 5,
                axisX: {
                  labelInterpolationFnc: function (value) {
                    return value[0];
                  }
                }
              }]
            ];

            var simpleBarChart = Chartist.Bar('#simpleBarChart', dataSimpleBarChart, optionsSimpleBarChart, responsiveOptionsSimpleBarChart);

            //start animation for the Emails Subscription Chart
            md.startAnimationForBarChart(simpleBarChart);


            var dataMultipleBarsChart = {
              labels: [<?=$name3?>],
              series: [
                [<?=$jum3?>],
                [<?=$jumm3?>]
              ]
            };

            var optionsMultipleBarsChart = {
                seriesBarDistance: 10,
                axisX: {
                    showGrid: false
                },
                height: '300px'
            };

            var responsiveOptionsMultipleBarsChart = [
              ['screen and (max-width: 640px)', {
                seriesBarDistance: 5,
                axisX: {
                  labelInterpolationFnc: function (value) {
                    return value[0];
                  }
                }
              }]
            ];

            var multipleBarsChart = Chartist.Bar('#multipleBarsChart', dataMultipleBarsChart, optionsMultipleBarsChart, responsiveOptionsMultipleBarsChart);

            //start animation for the Emails Subscription Chart
            md.startAnimationForBarChart(multipleBarsChart);
        }
		
		
		
		
    });
</script>