import base64
import io
import sys
import matplotlib.pyplot as plt
import mysql.connector

gebruiker_id = sys.argv[1]

mydb = mysql.connector.connect(
    host="localhost",
    user="aniez",
    password="aniez",
    database="budgetteren"
)

mycursor = mydb.cursor()
mycursor.execute(
    "SELECT SUM(inkomsten), SUM(uitgaven), SUM(vastelasten) FROM geld WHERE gebruiker_id = %s",
    (gebruiker_id,)
)
row = mycursor.fetchone()
mycursor.close()
mydb.close()

if row[0] is None:
    print("EMPTY")
else:
    categories = ["Inkomsten", "Uitgaven", "Vaste lasten"]
    values = [float(row[0]), float(row[1]), float(row[2])]

    plt.bar(categories, values, color=["#667eea", "#e05366", "#764ba2"])
    plt.title("Overzicht maandbegroting")
    plt.ylabel("€ euro's per maand")

    buf = io.BytesIO()
    plt.savefig(buf, format="png")
    print(base64.b64encode(buf.getvalue()).decode())
