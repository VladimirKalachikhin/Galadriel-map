[Русское описание](README.ru-RU.md)  
# GaladrielMap [![License: CC BY-NC-SA 4.0](screenshots/Cc-by-nc-sa_icon.svg)](https://creativecommons.org/licenses/by-nc-sa/4.0/deed.en)
This is a server-based chart plotter navigation software for pleasure crafts, motorhomes, and off-road cars. The application can be placed on a weak server such as RaspberryPi, NAS or router and used on full clients such as tablets and smartphones. Only browser need.
<div style='float:right;'><a href='https://github.com/VladimirKalachikhin/Galadriel-map/discussions'>Forum</a>
</div>

## v. 3.3
![screen](screenshots/s10.jpeg)<br>
Technically this an online tiles map viewer. With [GaladrielCache](https://github.com/VladimirKalachikhin/Galadriel-cache) -- this an offline viewer with tile grabbing features. It is assumed that the application is used in the onboard local area network of the boat or car. The author uses it from the [wi-fi router/GSM modem under OpenWRT](https://github.com/VladimirKalachikhin/MT7620_openwrt_firmware) as a server on his sailboat "Galadriel".  

**The author is not responsible for the consequences of using the GaladrielMap for navigation. It is not guaranteed that any of the information on the screen is correct, including but not limited to spatial position, speed, depth, and direction of movement.**

The GaladrielMap created with use a lot of famous projects, so don't forget to install [dependenses](#dependences-and-thanks).  

This code is written without using AI, "best practices," OOP, and an IDE.


## Features
* [Online and offline user-defined maps](#maps)
* * [Mapbox-style tiles maps](#mapbox-style-tiles-maps)
* [Positioning](#positioning) with GNSS receivers
* [Tracking](#tracking)
* [Display routes and POIs](#routes-and-pois) files in gpx, kml and csv format
* * [CSV](#csv)
* * [Some POI sources](#some-poi-sources)
* * * [BALTIC BOATHARBORS ANG NATURHARBORS](#baltic-boatharbors-ang-naturharbors)
* * * [NVPEDIA](#nvpedia)
* * * [SaimaaPOI](#saimaapoi)
* [Creating and edit a route](#creating-and-edit-a-route) localy and save it to the server in gpx format
* [Follow to the route](#follow-to-the-route)
* [Automatic route planning](#automatic-route-planning)
* [Exchange coordinates](#exchange-coordinates) via clipboard
* [Clear screen](#clear-screen)
* [Weather forecast](#weather-forecast) from [Thomas Krüger Weather Service](http://weather.openportguide.de/index.php/en/)
* [Display AIS info](#display-ais-info)
* [Collision detection](#collision-detection)
* [netAIS support](#netais)
* [A Man OverBoard feature](#a-man-overboard)
* [Authorisation](#authorisation)
* Optimised for E-Ink screens [Dashboard](#dashboard)
* [Panoramic view](#panoramic-view)
* [Control the GaladrielCache Loader](#the-galadrielcache-loader)
* English or some other languages interface, dependent of browser language settings

- [Work on OpenWRT](#work-in-openwrt)
- [Work on VenusOS](#work-in-venusos)

 [Support](#support)


## Compatibility
PHP>=7, Linux, OpenWRT, VenusOS. Modern browsers include mobile.  
You pay with performance for the fact that this works in PHP 8.

## Restrictions
http, not https

## Demo
~~Full feature [live demo](http://130.61.159.53/map/). Sometimes there floating a virtual sailboat.~~ 
Unfortunately, the Oracle Inc. turned out to be a crook, so the demo does not work.


## Ready to use images
[Available](https://github.com/VladimirKalachikhin/GaladrielMap-Demo-image/) ready to use virtual machine disk image and Raspberry Pi bootable image. It's a fully configured Linux system with GaladrielMap, GaladrielCache, netAIS, gpsd, gpxlogger, etc. for test and builds own onboard server. 


## Install&configure:
You must have a web server under Linux with web server and php <8 support. Just copy app, dependences and set paths.  
Paths and other are set and describe in _params.php_  
More detailed instructions are available in _emergencykit/_ directory.


## Quick start or Emergency kit
All you need to install, including dependences, are in _emergencykit/_.  See README.txt how to install.
You may download full pack -- more 10MB, or without vector tiles support and screenshots pack -- less them 3MB.


## Dependences and thanks
* [Leaflet](https://leafletjs.com/) < 1.8 in _leaflet/_ directory
* [Coordinate Parser](https://github.com/servant-of-god/coordinate-parser) in _coordinate-parserPATCHED/_ directory
* [L.TileLayer.Mercator](https://github.com/ScanEx/L.TileLayer.Mercator) as _L.TileLayer.Mercator/src/L.TileLayer.Mercator.js_
* [Leaflet.Editable](https://github.com/Leaflet/Leaflet.Editable) in _Leaflet.Editable/_ directory
* [Leaflet.RotatedMarker](https://github.com/bbecquet/Leaflet.RotatedMarker) as _Leaflet.RotatedMarker/leaflet.rotatedMarker.js_
* [Leaflet Measure Path](https://github.com/ProminentEdge/leaflet-measure-path) in _leaflet-measure-path/_ directory
* [leaflet-sidebar-v2](https://github.com/nickpeihl/leaflet-sidebar-v2) in _leaflet-sidebar-v2/_ directory
* [maplibre-gl-js](https://github.com/maplibre/maplibre-gl-js) in _maplibre-gl/dist/_ directory
* [maplibre-gl-leaflet](https://github.com/maplibre/maplibre-gl-leaflet) as _maplibre-gl-leaflet/leaflet-mapbox-gl.js_
* [maplibre-contour](https://github.com/onthegomap/maplibre-contour) as _maplibre-contour/dist/index.js_
* [supercluster](https://github.com/mapbox/supercluster) as _supercluster/dist/supercluster.js_
* [gpsdPROXY](https://github.com/VladimirKalachikhin/gpsdPROXY) in _gpsdPROXY/_ directory. At least v. 1.4 required.
* [polycolorRenderer](https://github.com/VladimirKalachikhin/polycolorRenderer) in _polycolor/_ directory  
* [value2color](https://github.com/VladimirKalachikhin/value2color) in _value2color/_ directory  
* [long-press-event](https://github.com/john-doherty/long-press-event) as _long-press-event/dist/long-press-event.min.js_
* [Leaflet.TextPath](https://github.com/makinacorpus/Leaflet.TextPath/) as _Leaflet.TextPath/leaflet.textpath.js_

Create a local copy of dependences and/or edit _index.php_


## More thanks
* [leaflet-omnivore](https://github.com/mapbox/leaflet-omnivore) for leaflet-omnivore. This patched to show markers, non well-formed gpx files and more.
* [Metrize Icons by Alessio Atzeni](https://icon-icons.com/pack/Metrize-Icons/1130) for icons.
* [Typicons by Stephen Hutchings](https://icon-icons.com/pack/Typicons/1144) for icons.
* [Map Icons Collection](https://mapicons.mapsmarker.com/) for icons.
* [On/Off FlipSwitch](https://proto.io/freebies/onoff/)
* [leaflet-tracksymbol](https://github.com/lethexa/leaflet-tracksymbol) which became the basis for display AIS data
* [openmaptiles](https://github.com/openmaptiles/fonts) for Open Font Glyphs for GL Styles
* [GitHub MAPBOX project](https://github.com/mapbox) for navigation ui resources
* [OpenMapTiles](https://github.com/openmaptiles) for Mapbox GL basemap style
* [leaflet-ais-tracksymbol](https://github.com/PowerPan/leaflet-ais-tracksymbol) for ideas
* Mastiff for Norwegian localisation


## Maps
The GaladrielMap applies [OSM-style tiles map](https://wiki.openstreetmap.org/wiki/Tiles), both raster and vector. It can be one OSM- or mapbox-like on-line map or with [GaladrielCache](https://github.com/VladimirKalachikhin/Galadriel-cache) any number of stacked maps, online and offline.  
![stacked maps](screenshots/s1.jpeg)<br>
The map source is set in the  _params.php_, and if it is [GaladrielCache](https://github.com/VladimirKalachikhin/Galadriel-cache) (default), you have available any number of user-defined map sources. How to define a new map -- described in [GaladrielCache](https://github.com/VladimirKalachikhin/Galadriel-cache) project.  
At least, it include  
[Open Sea Map](http://www.openseamap.org/)  
[Open Topo Map](https://opentopomap.org/about)  
maps.  
The right way is to select a little lot of favourite maps (by long-click or right-swap) from all maps in map list. This makes it easy to switch between them. 

### Mapbox-style tiles maps
#### Map in .mbtiles file
With [GaladrielCache](https://github.com/VladimirKalachikhin/Galadriel-cache) you can use mapbox maps in separate files. To connect such a file with RASTER tiles to the GaladrielMap, you need to place it in the `$mapSourcesDir` directory (`tiles/` by default). For vector tiles, you need to prepare a style file manualy.
#### MBTiles vector tiles 
GaladrielMap has limited support the Mapbox-style vector tiles maps. [Mapbox style file](https://docs.mapbox.com/mapbox-gl-js/style-spec/) must be placed on `$mapSourcesDir` directory of the [GaladrielCache](https://github.com/VladimirKalachikhin/Galadriel-cache) with **{mapname}.json** name. (See [GaladrielCache](https://github.com/VladimirKalachikhin/Galadriel-cache) docs.) Sprites and glyphs you can find in _styles/_ directory.


## Positioning
 ![Positioning](screenshots/s2.jpeg)<br>
 GaladrielMap gets realtime spatial data and other info via [gpsd](https://gpsd.io/). Usually enough plug a GNSS receiver to the server.  
How to install and configure gpsd see [gpsd pages](https://gpsd.io/).  
Also, GaladrielMap can get data from VenusOS or Signal K - localy or via LAN. If GaladrielMap don't find **gpsd**, it it tries to discover Signal K and then VenusOS on LAN and takes the data from there.

Map **always** sets to current position. This behavior can be temporarily disabled on the <img src="img/settings1.svg" alt="Settings" width="24px"> menu. Following the cursor is disabled if <img src="img/route.svg" alt="Route" width="24px"> or <img src="img/download1.svg" alt="Loader" width="24px"> menu are open.  
The position cursor indicates **heading**, and velocity vector indicates **course**, if both parameters are available from a data source. If there is one, then they show the same, and what exactly is indicated on the <img src="img/speed1.svg" alt="Loader" width="24px"> dashboard.


## Tracking
GaladrielMap uses `gpxlogger` app from the gpsd-clients packet to log track on your server. Control `gpxlogger` are in <img src="img/track.svg" alt="Handle tracks" width="24px"> tab.  
GaladrielMap displays the current track as a not well-formed gpx file. Other tracks may be displayed simultaneously.  
Run _chkGPXfiles.php_ in cli to repair non-well-formed gpx files for other applications.  
Tracks placed in _tracks_ directory on the server as it described in _params.php_.  
Installation and configuring the `gpxlogger` describe in  [gpsd](https://gpsd.io/) documentation. You may use any other server-side logger for tracking in gpx format, set up it in _params.php_. If not - the logged track will still be updated if its name will be recognized as "current track" (see _params.php_).  


## Routes and POIs
 ![Display routes and POIs](screenshots/s5.jpeg)<br>
 GaladrielMap display tracks, routes and PointOfInterest on gpx, kml and csv formats. Place you routes and POIs files to _route_ directory on the server as it directory described in _params.php_. Open <img src="img/poi.svg" alt="POI" width="24px"> tab.  
If there is depth in the gpx track, it can be shown by color along line (see _params.php_).

### CSV
Comma-Separated Values text file - the simplest way of cooking personal POI for your trip. Only text editor needed. But, to avoid mistakes, any spreadsheet recommended.  
The first line in the CSV file must be field names. Good choice is a   `"number","name","description","type","link","latitude","longitude"`  
as the [_gpsbabel_ doc](https://www.gpsbabel.org/htmldoc-1.7.0/fmt_unicsv.html) recommends.  
Latitude and longitude may be in degrees, minutes and seconds, 61°04.7'N for example, or in decimal degrees.
Place your CSV to _route_ directory on the server as it directory described in _params.php_. Avoid setting file names in _route_ same as names in _tracks_ directory.

### Some POI sources
#### BALTIC BOATHARBORS ANG NATURHARBORS
["This book (in English) contains information about near 1800 marinas, naturharbors and anchorages, located on the Baltic seafront"](https://parusanarod.ru/bib/books/harbors/index.htm)  
It's paid, but has a gpx with all of the points. Unfortunately, apart from the codinates, there is nothing else in gpx.

#### NVPEDIA
[www.free-x.de/nvpedia/](https://www.free-x.de/nvpedia/)  
An illustrated guide to the anchor lots, berths and marinas of the German and Dutch coasts of the Baltic Sea, in html format. In German, free.  
##### Installing the NVPEDIA in GaladrielMap
* Copy (or create a link) the `nvpedia/` directory from the archive to the GaladrielMap directory (`/map/` by default).
* Copy (or create links) all gpx files from the archive to the directory `/map/route/`.

Don't forget to assign rights. Open the panel <img src="img/poi.svg" alt="POI" width="24px">.

#### SaimaaPOI
Ports and piers on Lake Saimaa in Finland [SaimaaPOI](https://github.com/VladimirKalachikhin/Saimaa-POI).  
File with geospatial photolinks on CSV format has too.  



## Creating and edit a route
 ![Creating a route](screenshots/s3.jpeg)<br>
Open <img src="img/route.svg" alt="Handle route" width="24px"> tab to navigational plotting feature. You can create and edit a route and waypoints on the local device, and/or save it to server to _route_ directory.  
 This feature includes a base gpx route editing tool. You can edit any gpx route from the server in the same way as local route, and save it under the same or new name. Displaying edited routes update automatically on all connected devices.  
 Good case for use -- navigational plotting by the navigator in a dry and warm booth for the steersman on the rain and wind.  
 But it is only a base gpx route editor. Gpx &lt;metadata&gt; not supported, and point &lt;extensions&gt; (GARMIN like it) not supported too. Be careful to edit and save exists gpx.  
 Also be careful with danger of unauthorized edit routes from guests and childrens. Disable the auto-update routes via _params.php_.  
 
For route planning, it is useful to find coordinates by geographical name or postal address, if there is an Internet connection, of course. And vice versa -- getting the nearest address for the screen centre. Use the input field for it.


## Follow to the route
On the <img src="img/route.svg" alt="Handle route" width="24px"> tab you can start following the specified route. Draw the route as described above, and click the "Follow" button. This will instruct the [gpsdPROXY](https://github.com/VladimirKalachikhin/gpsdPROXY) to define waypoints. The GaladrielMap will show the direction to the next waypoint and the circle of the hit.  
You can select the next or previous waypoints.  
You can also specify the route in the existing .gpx file.  
In the editor, you can change the route you are following. After saving, following a new route will begin.


## Automatic route planning
![Automatic route planning](screenshots/s19_en.jpeg)<br>
If [seaAutoRouter](https://github.com/VladimirKalachikhin/seaAutoRouter) is present, specify the $autoRouter parameter in _params.php_, and the panel <img src="img/route.svg" alt="Route" width="24px"> will offer the option to automatically create a route, taking into draught and vertical clearance. To do this, build a route manually by specifying at least two points, and click “AutoRoute”. The route will be plotted through all the specified points, with the exception of those waypoints that are located on land. The starting and ending points still need to be placed in an area with an acceptable depth.  
The automatically generated route is a standard GPX file located on the server. It can also be opened, closed, and followed.


## Exchange coordinates
To get current position to clipboard to share it via other apps - tap on Position on <img src="img/speed1.svg" alt="Dashboard" width="24px"> tab.  
Also, tap on POI name on point's popup to get a position of this point.  
To get coordinates of any point - open <img src="img/route.svg" alt="Handle route" width="24px"> tab. Coordinates of crosshair will be in the input text field.  
To fly map by coordinates type they of any format to this field and press button.


## Clear screen
In the <img src="img/settings1.svg" alt="Settings" width="24px"> menu you can assign an invisible zone on the screen, tap which will remove all controls. This can be handy for very small screens.


## Weather forecast
 ![Weather forecast](screenshots/s8.jpeg)<br>
If there is an Internet connection you can get the weather forecast from [Thomas Krüger Weather Service](http://weather.openportguide.de/index.php/en/).


## Display AIS info
![AIS info](screenshots/s9-1.jpeg)<br>
The GaladrielMap displayed AIS data via [gpsdPROXY](https://github.com/VladimirKalachikhin/gpsdPROXY) from [gpsd](https://gpsd.io/) or directly from [Signal K](https://signalk.org/). The gpsd may need additional set up to get AIS flow from AIC transmitters, but usually no need for additional set up to get data from the AIS receiver.  
Displaying AIS data is disabled by default, so you must enable it by uncomment string with $aisServerURI variable in _params.php_. To temporarily disable displaying AIS data use switch in <img src="img/settings1.svg" alt="Settings" width="24px"> menu.  
As displaying AIS data from gpsd need gpsdPROXY, you MUST use gpsdPROXY as position data service. Set up $gpsdHost and $gpsdPort variables in _params.php_ to this.


## Collision detection
![collision indicate](screenshots/s11.png)<br>  
The GaladrielMap shows information on possible collisions calculated by the gpsdPROXY. Potentially dangerous objects are highlighted and their direction is indicated by an arrow.  
Do not rely too much on the collision detection system. Remember that **no information issued or not issued by the collision detection system can be the basis for the actions or inaction of the navigator.** Be careful.


## netAIS support
![netAIS](screenshots/s13.jpeg)<br>
The [netAIS](https://github.com/VladimirKalachikhin/netAIS) is the local service to exchange position information inside of a private group via internet.  
GaladrielMap displayed full netAIS info, include text messages, MOB and dangers.  
For example, three members of the same private group see each other on its screens.


## A Man OverBoard
![A Man OverBoard](screenshots/s14.jpeg)<br>
Sets marker, stretches the line to and indicates distance and direction to MOB just by open tab.  
Tap to <img src="img/mob.svg" alt="MOB button" width="24px"> opens MOB tab and start MOB mode. Track logging turned on, positions the MOB markers saved to the server. You may add new markers and dragging markers to a new position. Tap to marker to select it for stretches the direction line to. Tap on indication of MOB position copies it to clipboard.  
MOB information spreading to all connected devices and may edit from any of this.  
To finalize MOB mode tap to the dot left of the "Cancel" button first.  

Also, the AIS Search and Rescue Transmitter (SART) messages AIS-MOB and AIS-EPIRB starts the MOB mode, but without enabling track recording.


## Authorisation
A simple authorization system is designed to divide users into those who have access to all features and those whose possibilities are limited. The limitations are that there is no access to the functions that modify the data on the server, except for the MOB mode activation.  
Authorization data is specified in the [gpsdPROXY](https://github.com/VladimirKalachikhin/gpsdPROXY)'s configuration file. If they are not specified there,
you can specify a list of addresses or/and subnets from which full access is allowed (white list) or, conversely, a list of addresses and subnets from which full access is prohibited (black list). See `params.php` for details.  



## Dashboard
_dashboard.php_ - the separate app to display some instruments attached to gpsd, on weak (and/or old) devices, such as e-ink readers, for example.  
Instruments from Signal K not displayed.  
![Dashboard velocity](screenshots/s6.jpeg)<br>
![Dashboard heading](screenshots/s7.jpeg)<br>

~~[Live demo](http://130.61.159.53/map/dashboard.php)~~  
Unfortunately, the Oracle Inc. turned out to be a crook, so the demo does not work.

The screen image optimized to different screen resolutions and should look good from little to big screens. Displayed velocity, depth and true and magnetic heading. You can use two or more devices to display different info. At the border of the screen is always visible the mark with general direction.  
The Dashboard allows you to set a visual and sound signal for dangerous events, such as shallow or speed.  
![Set alarm events](screenshots/s12.jpeg)<br>
Set up your browser to allow sound signal.  
The signal settings are local for every showing device, and it is triggered only if the device work. Be careful!  
If the course alarm is set, the set and current direction are displayed at the border of the screen as triangle and dash marks:  
![Course alarm marks](screenshots/s15.jpeg)<br>
When deviating from the course the visual and sound alarm fired:
![Course alarm](screenshots/s16.jpeg)<br>

The presence of the touch screen is assumed, and mode is switched by a tap to the next data type button on the screen.  
For some devices with JavaScript you may set up some hardware keys to switch mode, magnetic or true course and opening alarm menu. Use <img src="img/settings1.svg" alt="Settings button" width="24px"> button on bottom of alarm menu to set up it. Default keys is:

* ArrowDown for next mode
* ArrowUp for previous mode
* AltRight for alarm menu
* KeyM for magnetic course switch
 
No fanciful javascript, no fanciful css.  
Highly recommended to use [gpsdPROXY](https://github.com/VladimirKalachikhin/gpsdPROXY) if you want to see data other them velocity.

## Panoramic view
The GaladrielMap allows you to control the panorama viewer [DEMpanoPanel](https://github.com/VladimirKalachikhin/DEMpanoPanel). Enable this feature in the settings menu <img src="img/settings1.svg" alt="Settings" width="24px">.

Open the panorama control panel <img src="img/pano.svg" alt="Panorama" width="24px">. A cursor will appear on the map indicating the point of view and the direction of view. Move the cursor to the desired location in the usual way. To rotate the cursor, click inside it, move the mouse or finger across the screen, and click again.  
The panorama will display the specified viewpoint. The arrow buttons allow you to change the direction of your view without changing your viewpoint. If these actions are performed directly on the panorama screen, the panorama cursor on the GaladrielMap screen will change its position accordingly.

After the viewpoint and viewing direction are set to the panorama, all markers placed on the map by this GaladrielMap instance with the tools of the panel <img src="img/route.svg" alt="Route" width="24px"> "Route" will also be shown in the panorama.  
Conversely, pointing the mouse at a point on the panorama will open the Route panel and position the crosshair at the specified point.  
![Markers samply](screenshots/s18_en.jpeg)<br>


## The GaladrielCache Loader
![Control Loader](screenshots/s4.jpeg)<br>
Choose a region by specifying tile numbers by hand in the panel or by tap on tile number on the map. After tap the Ok button to  start loader.  
All displayed maps will be loaded from the current zoom to the maximum zoom. The loader runs on the server, so it autonomous and robust. Loader restart after server reboot and it will work until it finishes.  
For see of loaded tiles use coverage switch. 


## Work in OpenWRT
On powerful computers (Raspbery Pi, yes) on OpenWRT installation and startup of GaladrielMap are performed in the same way as on common Linux.  
On routers usually need custom firmware if the capacity of the built-in drive is insufficient. For example, [MT7620A based router OpenWRT firmware ](https://github.com/VladimirKalachikhin/MT7620_openwrt_firmware) for run GaladrielMap.
### System configuration
There is only one full user in the OpenWRT - _root_. But if you (at least) use php-fpm, the web server is running from _nobody_ by default. Therefore, some functions of GaladrielMap, such as fail-safe, will not work. Is necessary that the web server also works from root. 
For this:  
Edit `/etc/php7-fpm.d/www.conf`:  
```
;user = nobody
user = root
```
Edit `/etc/init.d/php7-fpm`:
```
#PROG="/usr/bin/php-fpm"
PROG="/usr/bin/php-fpm -R"
```
Reboot


## Work in VenusOS
The GaladrielMap mostly can work in VenusOS v2.80~38 or above. Or get data from it in LAN. To do this, you need:

* install php-cli. Run in ssh console:  

```
opkg update  
opkg install php-cli  
```

* enable "MQTT on LAN" feature. On VenusOS web remote console go Settings -> Services -> MQTT on LAN (SSL) and Enable.
* Have enough i-nodes on SD card for tiles.

### limitations
* VenusOS does not provide depth and AIS services.
* VenusOS does not provide track log service.
* VenusOS does not provide Tor service, so to avoid the tile loader ban and for netAIS raise the Tor on other computer.
* The data provided by VenusOS are not reliable enough, so be careful.
* It may be necessary to configure the system as described for OpenWRT.


## Support

[Discussions](https://github.com/VladimirKalachikhin/Galadriel-map/discussions)

The forum will be more lively if you make a donation at [ЮMoney](https://sobe.ru/na/galadrielmap)

### On paid
[Personal consulting](https://kwork.ru/it-support/20093939/galadrielmap-installation-configuration-and-usage-consulting)  

Available Raspberry Pi bootable image with Raspbian, OpenWRT or VenusOS. Image include GaladrielMap with GaladrielCache and netAIS (except VenusOS, this not have workable netAIS) and ready to use. You can also order burn image to SD card the capacity you need. Contact  [galadrielmap@gmail.com](mailto:galadrielmap@gmail.com) 

It is possible to order WiFi router/internet access point with OpenWRT (such as [MT7620A based router](https://github.com/VladimirKalachikhin/MT7620_openwrt_firmware) or other) with fully configured and ready to use GaladrielMap. Contact  [galadrielmap@gmail.com](mailto:galadrielmap@gmail.com) 

