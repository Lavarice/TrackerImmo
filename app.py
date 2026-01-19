from flask import Flask, request, jsonify
import mysql.connector

DB_CONFIG = {
    "host": "127.0.0.1",
    "user": "root",
    "password": "",
    "database": "tracker_immo",
}

app = Flask(__name__)


def get_db():
    return mysql.connector.connect(**DB_CONFIG)


@app.get("/ads")
def get_ads():
    type_ = request.args.get("type", "tous")
    min_price = request.args.get("min_price")
    max_price = request.args.get("max_price")
    location = request.args.get("location", "")
    q = request.args.get("q", "")
    favorites_only = request.args.get("favorites_only") == "1"
    sort = request.args.get("sort", "recent")

    sql = """
        SELECT id, title, type, price, location, url, image_url, is_favorite, created_at
        FROM listings
        WHERE 1=1
    """
    params = []

    if type_ != "tous":
        sql += " AND type = %s"
        params.append(type_)

    if min_price:
        sql += " AND price >= %s"
        params.append(int(min_price))

    if max_price:
        sql += " AND price <= %s"
        params.append(int(max_price))

    if location:
        sql += " AND location LIKE %s"
        params.append(f"%{location}%")

    if q:
        sql += " AND title LIKE %s"
        params.append(f"%{q}%")

    if favorites_only:
        sql += " AND is_favorite = 1"

    if sort == "price_asc":
        sql += " ORDER BY price ASC, created_at DESC"
    elif sort == "price_desc":
        sql += " ORDER BY price DESC, created_at DESC"
    else:
        sql += " ORDER BY created_at DESC, id DESC"

    conn = get_db()
    cur = conn.cursor(dictionary=True)
    cur.execute(sql, params)
    rows = cur.fetchall()
    cur.close()
    conn.close()

    return jsonify(rows)


if __name__ == "__main__":
    # debug=True pour voir les erreurs facilement en dev
    app.run(host="127.0.0.1", port=5000, debug=True)
