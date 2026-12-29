import os
from flask import Flask, request
import psycopg2

PORT = int(os.environ["PORT"])

app = Flask(__name__)


def get_db_connection():
    return psycopg2.connect(
        host=os.environ["POSTGRES_HOST"],
        port=int(os.environ["POSTGRES_PORT"]),
        user=os.environ["POSTGRES_USER"],
        password=os.environ["POSTGRES_PASSWORD"],
        dbname=os.environ["POSTGRES_DB"],
    )


@app.route("/")
def hello_world():
    for name, value in request.headers.items():
        print(f"{name}: {value}")

    conn = get_db_connection()
    try:
        with conn.cursor() as cur:
            cur.execute("SELECT version();")
            version = cur.fetchone()[0]
    finally:
        conn.close()

    return f"Hello, Python with Postgres 1! PostgreSQL: {version}"


if __name__ == "__main__":
    app.run("0.0.0.0", PORT)
