import sys
from time import sleep
from wifi import Wifi
from class_webserver import Webserver
from class_thingsboard import Thingsboard
from class_dht11 import Dht11sensor
from class_mpu6050 import MPU6050
from class_hcsr import Afstand
from class_alarm import Alarm
from class_gps import GPS
from class_lcd import Lcddisplay
from class_fartgraense import Fartgraense
#from class_batteri import Batteri
lcd = None

def opret_klasse(navn, klasse, *args, **kwargs):
    try:
        if lcd:
            lcd.skriv(1, f"{navn}: opstartet")
        return klasse(*args, **kwargs)
    except Exception as e:
        print("Kunne ikke starte", navn)
        if lcd:
            lcd.skriv(1, f"Kunne ikke starte: {navn}")
        sys.print_exception(e)
        return None

def start_funktion(navn, funktion, *args):
    try:
        return funktion(*args)
    except Exception as e:
        print("Fejl i", navn)
        sys.print_exception(e)
        return None

def uden_dansk(tekst):
    tekst = tekst.replace("æ", "ae").replace("ø", "oe").replace("å", "aa")
    tekst = tekst.replace("Æ", "Ae").replace("Ø", "Oe").replace("Å", "Aa")
    return tekst

# ---------- Opstart ----------
print("main")
lcd = opret_klasse("Lcd display", Lcddisplay)
if lcd:
    start_funktion("Lcddisplay", lcd.clearlinje,0)
    start_funktion("Lcddisplay", lcd.clearlinje,1)
    start_funktion("Lcddisplay", lcd.clearlinje,2)
    start_funktion("Lcddisplay", lcd.clearlinje,3)
net = opret_klasse("Wifi", Wifi)
if net:
    net.connect_wifi()
    sleep(3)
web = opret_klasse("Webserver", Webserver)  
gps = opret_klasse("GPS", GPS, web)
tb = opret_klasse("Thingsboard", Thingsboard)
dht = opret_klasse("DHT11", Dht11sensor, web)
mpu = opret_klasse("MPU6050", MPU6050, web)
hcsr04 = opret_klasse("HCSR04", Afstand, web)
alarm = opret_klasse("Alarm", Alarm, web, mpu)   # buzzer GPIO19, LED-ring GPIO27
fg = opret_klasse("Fartgraense", Fartgraense, max_afstand=60)
#bat = opret_klasse("Batteri", Batteri)

if tb and alarm:
    tb.client.set_server_side_rpc_request_handler(alarm.tb_besked)


# ---------- Funktioner ----------
'''
def laes_gps():
    gps.opdater()
    return gps.data()
'''

def laes_afstand():
    hcsr04.gennemsnit()
    return hcsr04.data()


def laes_fartgraense():
    lat, lon = gps.position()
    if fg.skal_hente(lat, lon):
        fg.hent(lat, lon)
    fg.find_graense(lat, lon)
    if fg.for_hurtig(gps.fart()):
        print("For hurtigt!", gps.fart(), "km/t, grænsen er", fg.graense)
    return fg.data()


def vis_fartgraense():
    if fg.graense is None:
        lcd.skriv(2, "Max: ? km/t")
        lcd.skriv(3, "Ingen vejdata")
    else:
        lcd.skriv(2, "Max:" + str(fg.graense) + " Fart:" + str(round(gps.fart())) + " km/t")
        lcd.skriv(3, uden_dansk(fg.vejnavn))


sleep(3)  # afvent opstarten
print("kørslen starter")

while True:
    data = {}

    if gps:
        start_funktion("GPS", gps.opdater or {})
        gps_opdat=start_funktion("GPS", gps.har_signal or {})
        data.update(start_funktion("GPS", gps.data) or {})
    if gps and fg and gps_opdat:
        data.update(start_funktion("Fartgraense", laes_fartgraense or {}) or {})
    if lcd and fg:
        start_funktion("LCD fartgraense", vis_fartgraense or {})
    #if bat:
        bat_rest= 57 #start_funktion("Bat i %",rest_vaerdi or {})
        
    if hcsr04:
        data.update(start_funktion("HCSR04", laes_afstand) or {})
    if dht:
        data.update(start_funktion("DHT11", dht.data) or {})
    '''
    if mpu:
        data.update(start_funktion("MPU6050", mpu.data) or {})
    if alarm:
        data.update(start_funktion("Alarm", alarm.opdater, data) or {})
    '''
    if lcd:
        start_funktion("Lcddisplay", lcd.clearlinje,1)
    
    if tb:
        start_funktion("Thingsboard check_msg", tb.client.check_msg)  # henter beskeder fra Thingsboard
        start_funktion("Thingsboard", tb.send, data)
        if lcd:
            start_funktion("Lcddisplay", lcd.clearlinje,1)
    
    if lcd:
        start_funktion("Lcddisplay", lcd.skriv, 0, f"Lat: {data.get('latitude')}")
        start_funktion("Lcddisplay", lcd.skriv, 1, f"Lon: {data.get('longitude')}")
        start_funktion("Lcddisplay", lcd.skriv_ved, 0, 17, f"{bat_rest}%" )

    
    sleep(1)