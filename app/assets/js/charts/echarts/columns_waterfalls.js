$(function () {
    require.config({
        paths: {
            echarts: 'assets/js/plugins/visualization/echarts'
        }
    });

    require(
        [
            'echarts',
            'echarts/theme/limitless',
            'echarts/chart/bar',
            'echarts/chart/line'
        ],

        function (ec, limitless) {
            var basic_columns = ec.init(document.getElementById('basic_columns'), limitless);

            var cubCount = 0, bulbulCount = 0, scoutCount = 0, rangerCount = 0, roverCount = 0, guideCount = 0, bunniesCount = 0;
            
            $.ajax({
                type: 'post',
                url: 'scouts_guides_actions_file/gettotalcountmember.php',
                async: false,
                success: function(msg) {
                    result = JSON.parse(msg);
                    console.log(result); // Check the structure of result in console
                    
                    // Iterate over result and store values
                    var memberCounts = {};
                    result.forEach(function(item) {
                        memberCounts[item.member_type] = item.member_count;
                    });
                    
                    cubCount = memberCounts['cub'] || 0;
                    bulbulCount = memberCounts['bulbul'] || 0;
                    scoutCount = memberCounts['scout'] || 0;
                    rangerCount = memberCounts['ranger'] || 0;
                    roverCount = memberCounts['rover'] || 0;
                    guideCount = memberCounts['guide'] || 0;
                    bunniesCount = memberCounts['bunnies'] || 0;
                }
            });

            basic_columns_options = {

                // Setup grid
                grid: {
                    x: 40,
                    x2: 40,
                    y: 35,
                    y2: 25
                },

                // Enable drag recalculate
                calculable: true,

                // Horizontal axis
                xAxis: [{
                    type: 'category',
                    data: ['cub', 'bulbul', 'scout', 'ranger', 'rover', 'guide', 'bunnies']
                }],

                // Vertical axis
                yAxis: [{
                    type: 'value'
                }],

                // Add series
                series: [
                    {
                        name: 'Evaporation',
                        type: 'bar',
                        data: [cubCount ,bulbulCount ,scoutCount ,rangerCount ,roverCount ,guideCount ,bunniesCount],
                        itemStyle: {
                            normal: {
                                label: {
                                    show: true,
                                    textStyle: {
                                        fontWeight: 500
                                    }
                                }
                            }
                        },
                    },
                   
                ]
            };

            basic_columns.setOption(basic_columns_options);
            
            window.onresize = function () {
                setTimeout(function () {
                    basic_columns.resize();
                }, 200);
            }
        }
    );
});