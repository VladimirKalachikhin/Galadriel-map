<?php
// https://www.iban.com/country-codes
$homeHeaderTXT = 'Maps';
$showMapsTogglerTXT = "'All maps','Selected maps'";
$dashboardHeaderTXT = 'Speed&heading';
$dashboardSpeedTXT = 'Speed';
$dashboardSpeedMesTXT = 'km/h';
$dashboardDepthMesTXT = 'Depth';
$dashboardMeterMesTXT = 'meters';
$dashboardKiloMeterMesTXT = 'km.';
$dashboardCourseTXT = "Course over groung";
$dashboardCourseAltTXT = "Путевой угол";
$dashboardHeadingTXT = 'Heading';
$dashboardHeadingAltTXT = 'Истинный курс';
$dashboardMHeadingTXT = "Magnetic heading";
$dashboardMHeadingAltTXT = "Магнитный курс";
$dashboardPosTXT = 'Position';
$dashboardPosAltTXT = 'Широта &nbsp; Долгота';
$dashboardSpeedZoomTXT = 'Velocity vector - distance for';
$dashboardSpeedZoomMesTXT = 'minutes';

$tracksHeaderTXT = 'Tracks';
$loggingTXT = 'Track logging';

$measureHeaderTXT = 'Handle route';
$routeControlsBeginTXT = 'Begin';
$routeControlsContinueTXT = 'Continue';
$routeControlsClearTXT = 'Erase';
$routePosTXT = "Latitude &nbsp; Longitude";
$goToPositionTXT = 'Flay map to';
$routeSaveTXT = 'Label';
$routeSaveTitle = 'Save route to a server';
$routeSaveDescrTXT = 'Description to file';
$editableObjectDescrTXT = 'Object description';
$followWPTbuttonTXT = 'Follow';
$nofollowWPTbuttonTXT = 'Cancel';

$routesHeaderTXT = 'Routes and POI';

$panoControlHeaderTXT = 'Panoramic view control';
$panoControlSlavesLabelTXT = 'Showing on:';
$panoControlFollowSwitchTXT = 'Follow the current position';
$panoControlKioskModeSwitchTXT = 'The control panel on the panorama';

$coverTXT = 'Coverage by the zoom';
$downloadHeaderTXT = 'Download';
$downloadZoomTXT = 'Zoom';
$downloadJobListTXT = 'Started downloading';
$downloadLoaderIndicatorOnTXT = 'Loader runs';
$downloadLoaderIndicatorOffTXT = 'Loader not runs. Click to run'; 

$settingsHeaderTXT = 'Settings';
$settingsCursorTXT = 'Follow <br>to cursor';
$settingsTrackTXT = 'Current track<br>always visible';
$settingsRoutesAlwaysTXT = 'Selected routes <br>always visible';
$settingsdistCirclesTXT = 'Show distance circles';
$settingsdistWindTXT = "Show wind symbol";
$DisplayAIS_TXT = 'Displaying AIS';
$hideControlsSwitchTXT = "Hide controls";
$hideControlsPositionTXT = "Location of the sensitive area on the screen";
$minWATCHintervalTXT = 'Update the position not quickly than, sec.';

$integerTXT = 'Integer';
$realTXT = 'Real';
$clearTXT = 'Clear';
$okTXT = 'Save';
$latTXT = 'Lat';
$longTXT = 'Lng';
$completeTXT = 'complete';
$copyToClipboardMessageOkTXT = 'Copy to clipboard OK ';
$copyToClipboardMessageBadTXT = 'Copy to clipboard FAILED ';

$mapInfoComplexTXT = 'Complex map';
$mapInfoProjectionTXT = 'Projection';
$mapInfoMinZoomTXT = 'Min zoom';
$mapInfoMaxZoomTXT = 'Max zoom';
$mapInfoBordersTXT = 'Borders';
$mapInfoVectorTXT = 'Vector';
$mapInfoRasterTXT = 'Raster';
$mapInfoStyleFileTXT = 'Style file';
$mapInfoLoadableTXT = 'Loadable from the Internet';
$mapInfoUseProxyTXT = 'Use proxy';
$mapInfoSourceTXT = 'Map description file';
$mapInfoDataTXT = 'The data';

$AISstatusTXT = array(
0=>'under way using engine',
1=>'at anchor',
2=>'not under command',
3=>'restricted maneuverability',
4=>'constrained by her draught',
5=>'moored',
6=>'aground',
7=>'engaged in fishing',
8=>'under way sailing',
11=>'power-driven vessel towing astern',
12=>'power-driven vessel pushing ahead or towing alongside',
15=>''
);
$AISshipTypeTXT = array(
0=>'',
20=>'Wing In Grnd',
21=>'Wing In Grnd, Hazard A',
22=>'Wing In Grnd, Hazard B',
23=>'Wing In Grnd, Hazard C',
24=>'Wing In Grnd, Hazard D',
25=>'Wing In Grnd',
26=>'Wing In Grnd',
27=>'Wing In Grnd',
28=>'Wing In Grnd',
29=>'SAR AIRCRAFT',
30=>'Fishing',
31=>'Towing',
32=>'Towing: length exceeds 200m or breadth exceeds 25m',
33=>'Dredger',
34=>'Dive Vessel',
35=>'Military Ops',
36=>'Sailing Vessel',
37=>'Pleasure Craft',
40=>'High-Speed Craft',
41=>'High-Speed Craft, Hazard A',
42=>'High-Speed Craft, Hazard B',
43=>'High-Speed Craft, Hazard C',
44=>'High-Speed Craft, Hazard D',
45=>'High-Speed Craft',
46=>'High-Speed Craft',
47=>'High-Speed Craft',
48=>'High-Speed Craft',
49=>'High-Speed Craft',
50=>'Pilot',
51=>'Search and Rescue',
52=>'Tug',
53=>'Port Tender',
54=>'Anti-Pollution',
55=>'Law Enforce',
56=>'Local Vessel',
57=>'Local Vessel',
58=>'Medical Transport',
59=>'Special Craft',
60=>'Passenger',
61=>'Passenger, Hazard A',
62=>'Passenger, Hazard B',
63=>'Passenger, Hazard C',
64=>'Passenger, Hazard D',
65=>'Passenger',
66=>'Passenger',
67=>'Passenger',
68=>'Passenger',
69=>'Passenger',
70=>'Cargo',
71=>'Cargo, Hazard A',
72=>'Cargo, Hazard B',
73=>'Cargo, Hazard C',
74=>'Cargo, Hazard D',
75=>'Cargo',
76=>'Cargo',
77=>'Cargo',
78=>'Cargo',
79=>'Cargo',
80=>'Tanker',
81=>'Tanker, Hazard A',
82=>'Tanker, Hazard B',
83=>'Tanker, Hazard C',
84=>'Tanker, Hazard D',
85=>'Tanker',
86=>'Tanker',
87=>'Tanker',
88=>'Tanker',
89=>'Tanker',
90=>'Other type',
91=>'Other type, Hazard A',
92=>'Other type, Hazard B',
93=>'Other type, Hazard C',
94=>'Other type, Hazard D',
95=>'Other type',
96=>'Other type',
97=>'Other type',
98=>'Other type',
99=>'Other type',
);

$mobTXT = "A man overboard!";
$addMarkerTXT = "Another marker";
$bearingTXT = "Bearing";
$distanceTXT = 'Distance';
$altDistanceTXT = 'расстояние';
$altBearingTXT = "Абсолютный азимут";
$removeMarkerTXT = "Remove marker";
$cancelMOBTXT = "Terminate";
$relBearingTXT = "'straight ahead',
'right ahead',
'to starboard',	
'right rear',
'directly astern',
'left rear',
'to port',	
'left ahead'";

$DEMcontourStepTXT = "Contour lines step is";

$shallowDepthTXT = "Shallow";
$dangerDepthTXT = "Danger depth";

$autoRouteButtonTXT = 'AutoRoute';
$autoRouteOkTXT = 'The route creation process has been launched.';
$autoRouteErrTXT = 'The route creation process could not be launched.';
$autoRouteNoRouteTXT = 'The route could not be create: the path was not found.';
$autoRouteStartUnsafeTXT = 'The route could not be create: the starting point is unsafe.';
$autoRouteFinishUnsafeTXT = 'The route could not be create: the finish point is unsafe.';
?>
