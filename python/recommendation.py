from flask import Flask, request, jsonify
from flask_cors import CORS

app = Flask(__name__)
CORS(app)  # يسمح بالوصول من Laravel

@app.route('/recommend', methods=['POST'])
def recommend():
    data = request.json
    user_id = data.get('user_id')
    last_product = data.get('last_product')

    # خوارزمية توصية وهمية كمثال
    if last_product == 'cake':
        recommendations = ['chocolate cake', 'strawberry cake', 'cheesecake']
    elif last_product == 'donut':
        recommendations = ['glazed donut', 'choco donut', 'sprinkle donut']
    else:
        recommendations = ['cupcake', 'cookie', 'brownie']

    return jsonify({'recommendations': recommendations})

if __name__ == '__main__':
    app.run(port=5050, debug=True)
